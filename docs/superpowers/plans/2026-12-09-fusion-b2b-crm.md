# Fusión ay_CRM + portal B2B (ay_cer) — Plan por fases

> Cada fase termina con: tests en verde, prueba en local (:8003), **validación del usuario** y commit/push.
> No se empieza una fase sin validar la anterior. El detalle tarea a tarea de cada fase se escribe al empezarla,
> con las dudas de la fase ya resueltas.

**Objetivo:** un único proyecto (repo `ay_cer-b2b-crm`) con el acceso y la interfaz del CRM, al que se añaden
las pantallas del B2B (Catálogo, Ofertas, Mis pedidos, Stock, Vencimientos y Facturas, Estadísticas de compra),
un dashboard de inicio para el vendedor, una vista de administrador y traducción a 5 idiomas.

**Arquitectura:** el login del CRM (a_acceso_crm + a_valida_usuario, `Auth` de Laravel con `GsbaseUserProvider`)
pasa a ser el único. `a_valida_usuario` aporta `cod_vendedor`, que decide el rol (XX = administrador,
dos dígitos = vendedor). Las acciones del B2B (`web_client`) se lanzan contra el mismo servidor/gestora/app/ejercicio
del usuario conectado, usando como "cliente activo" el cliente que el vendedor elija.

**Tecnología:** Laravel 13, PHP 8.4, PHPUnit 12, Bootstrap 5.3 + Bootstrap Icons + jQuery 3.1.1 + DataTables (interfaz del CRM, migrada a BS5 en la fase 0),
Chart.js (nuevo, copia local en `public/js`), traducciones `lang/*.json` del B2B.

**Fuente del B2B (solo lectura):** remoto `ref-cer` / carpeta `/home/ximo/proyecto_ay_cer/ay-cer`.

## Restricciones globales

- No se toca ay-obras-nuvol, ay_CRM ni ay_cer (repos congelados); todo va al repo de fusión.
- Nada de secretos en git; contraseñas solo en `.env`.
- Las contraseñas **no se cambian ni recuperan** desde la web: solo se gestionan en ay_cer.
- Inactividad: la sesión se cierra a los **10 minutos** sin actividad.
- Idiomas: los del B2B — es, en, de, fr, ru.
- Interfaz: la del CRM, migrada a Bootstrap 5 (decisión del 2026-12-11 tras la PoC). Las vistas del B2B (ya en BS5) se adaptan al estilo del CRM sin rehacerlas.
- Administrador: `cod_vendedor = 'XX'`, usuario `amplya_administrator`, sin contraseña **solo hasta producción**.

## Hechos comprobados (2026-12-09)

- `a_valida_usuario` (tilepeak/ay_cer) devuelve `cod_vendedor` desde el 2026-12-11: `{"ejercicios": [["(EJA) 2026 >> Tile Peak, S.L.", "EJA"]], "accesos": [], "code": 0, "cod_vendedor": "01", "msg_error": ""}` (test.amplya).
- La ventana `web_client` del B2B **existe en tilepeak/ay_cer**: `a_listacli_web` responde (509 bytes);
  `a_articulos_oferta` devuelve vacío (sin ofertas cargadas). En amplya/ay_cer sí devuelve ofertas.
- El B2B hoy: gestora fija `amplya` por `.env`; login con `a_password_web` (compara md5 en PHP); admin por lista
  fija en código (`ES00000`, `COMERS16`, `COMERS25`, `COMERS11`, `COMERS74`, `COMERS12`, `COMERS77`);
  cliente activo en `login_session` vía `a_password_web_2`; lista de clientes del comercial con `a_listacli_web`.
- El CRM no tiene librería de gráficos; el B2B tampoco.

## Fases

### Fase 0 — Migración del CRM a Bootstrap 5
- Plan detallado: `docs/superpowers/plans/2026-12-11-migracion-bootstrap-5.md` (6 tareas, validación por pantalla).
- PoC validada: rama `poc/bootstrap-5` (`053c377`).

### Fase 1 — Sesión y roles unificados
- **Hecha (2026-12-18)**: plan y estado en `2026-12-17-fase-1-sesion-roles.md` (D1–D3 resueltas; la recuperación de
  contraseña se queda, rehecha el 2026-12-16). Lo no probado, en la fase 9.
- `GsbaseUserProvider`: leer `cod_vendedor` de `a_valida_usuario` y guardarlo en el usuario
  (`cod_vendedor`, `es_admin` = `'XX'`, `es_vendedor` = dos dígitos). Sin `cod_vendedor` válido → (pendiente D3).
- Middleware de inactividad (10 min) para todas las rutas con sesión; contador en la barra superior (como el B2B).
- Quitar cambio y recuperación de contraseña (`/recupera_pass`, `/envia_pass` del CRM; `Auth::routes()` deja abiertas `/register` y `/password/reset`; pestaña "Seguridad" del B2B no se porta) y las vistas sin uso (`layouts/fk_fclientes`, `layouts/app`, `welcome`, `inicio.blade.php` raíz, `auth/passwords/*`, `auth/register`).
- Usuario `amplya_administrator` (pendiente D2).
- Tests: el gsBase falso (`tests/Support/fake_gsbase.php`) devuelve `cod_vendedor`; casos XX, `07`, vacío/erróneo; caducidad a los 600 s.


> **Beta 2026-12-21** (plan `2026-12-18-beta-inicio-b2b.md`): hecho lo marcado como «beta» en las fases 2–5.

### Fase 2 — Conexión B2B y "actuar como cliente"
**Beta: hecha** (`B2bGsbase`, `ClienteActivo`, selector en la barra; D4 sin confirmar).
- Servicio `App\Services\B2bGsbase` sobre la conexión del CRM (`miConexionGsbase`) para la ventana `web_client`
  (argumentos en texto, como en el B2B), con el mismo control de errores del logon.
- Selector de cliente activo: lista con `a_listacli_web` filtrada por vendedor (XX = todos; pendiente D4),
  cliente activo en sesión y visible en la barra superior; todas las consultas B2B usan ese cliente.
- Tests con el gsBase falso ampliado con las acciones `web_client` usadas.

### Fase 3 — Layout, menú e idiomas
**Beta: menú hecho** (Catálogo, Ofertas, Vencimientos y Estadísticas abren «Próximamente»; Mapa web y Ayuda pasan al menú del usuario). Idiomas y datos del vendedor, pendientes.
- Menú del CRM ampliado: Inicio (dashboard), CRM, Catálogo, Ofertas, Mis pedidos, Stock.
- Menú del usuario: datos del vendedor (pendiente D9), Vencimientos y Facturas, Estadísticas de compra, idioma, cerrar sesión (sin contraseña).
- Traer `SetLocaleMiddleware`, `LocaleController` (`/lang/{locale}`) y `lang/*` del B2B; traducir login, layout y menús.
- Título/marca: sustituir el provisional "ay-cer-B2B" cuando se decida el nombre.

### Fase 4 — Dashboard de inicio (datos ficticios)
**Beta: hecha** (`DashboardDatos`, `/inicio/datos`, Chart.js 4.4.7 en `public/vendor`).
- Columna 1: tarta Chart.js con Pedidos realizados / parcialmente servidos / servidos, leyenda al lado,
  rango de fechas (por defecto el mes actual), checks para filtrar los tres estados, clic en un sector → Mis pedidos
  filtrado por ese estado.
- Columna 2: barras con Oportunidades de negocio y Visitas pendientes (pendiente D6; reales si están definidos, si no ficticios).
- Los datos salen de una clase `DashboardDatos` con métodos por gráfico, para cambiar ficticio → real sin tocar la vista.

### Fase 5 — Pantallas del B2B con la interfaz del CRM (una sub-fase y validación por pantalla; al ser ya BS5 se adaptan, no se rehacen)
**Beta: 5b solo consulta (lista, filtros, detalle, imprimir; sin editar/grabar/borrar) y 5c hechas.**
- 5a Catálogo + Ofertas + carrito (`CartService`).
- 5b Mis pedidos: lista, detalle, edición, cálculo, grabar, borrar, imprimir.
- 5c Stock.
- 5d Vencimientos y Facturas + Estadísticas de compra + descarga de documentos/imágenes.

### Fase 6 — Vista de administrador (solo XX)
- `/admin`: cambiar logotipo (subida de imagen, validación de tipo/tamaño, se usa en layout y login; pendiente D7).
- "Cambiar el dashboard de un vendedor o del administrador": solo el hueco en la vista, **sin implementar**.

### Fase 7 — Traducción de las pantallas del CRM
- Visitas, Futuros Clientes y textos de JS (mensajes, DataTables) a los 5 idiomas.

### Fase 8 — Cierre
- `.env.example` con los valores de producción (8124, amplya-gestion, gsges_amp).
- Retirar lo que no se use del B2B (p. ej. `MultiDomainMiddleware`/`config/domains.php` si el logo pasa a admin; pendiente D8).
- Quitar el acceso sin contraseña de `amplya_administrator` antes de producción.

### Fase 9 — Pruebas y pendientes (decidido 2026-12-18: se deja todo para el final, tras la beta)

El usuario presenta una beta del CRM + B2B el lunes 2026-12-21 y no puede probar todo al 100 %. Lo que sigue quedó
**sin probar o por hacer** y se cierra en esta fase.

**Fase 1 — sin probar**
- Task 3 (futuros clientes del vendedor): commit sin la validación completa del usuario. Ver sus notas en
  `2026-12-17-fase-1-sesion-roles.md`.
- Traspasar a cliente y archivar acción: solo con el gsBase falso, no en vivo (escriben en tilepeak). Ojo: antes
  traspasar daba de alta un cliente vacío y archivar dejaba en `FC_TRES` solo la última acción; puede haber datos así
  en tilepeak de pruebas anteriores.
- El administrador (`XX`) en vivo: no hay usuario `amplya_administrator` con el que entrar (D2). Comprobar que ve
  todas las visitas (incluida la `00000`, sin vendedor) y todos los futuros clientes, y que elige vendedor y consultor.
- Que existan en tilepeak futuros clientes de otro vendedor: los 00001–00025 no los abre test.amplya, pero no se sabe
  si existen.
- Pestaña de visitas del CRM de un lead propio: enseña todas sus visitas aunque alguna sea de otro vendedor
  (decisión tomada sin consultar; confirmar).
- Listado de futuros clientes: el filtro de fecha de la próxima acción (`FC_FPA`) está en el servidor, pero la
  pantalla no tiene campos de fecha.
- Prueba en navegador (Chromium) de las pantallas de Visitas y Futuros Clientes con un vendedor: el listado de
  Futuros Clientes y los avisos de lead ajeno no se han visto en el navegador.
- Cierre por inactividad (Task 4): probado con 40 s, no con los 10 minutos reales. Con **varias pestañas**, cada una
  lleva su cuenta atrás y la que llega a cero cierra la sesión aunque se esté trabajando en otra (decidir si se
  sincronizan, p. ej. con `localStorage`). Ayuda y Mapa web no llevan contador (no usan el layout).
- `tools/respaldo.sh` (copia automática en GitHub cada 30 min) instalado en el crontab del usuario pero **sin commit**:
  va en la rama `respaldo/…`; falta hacerle commit en la rama de trabajo.

**Migración a Bootstrap 5**
- Task 5 (Ayuda y Mapa web) aplazada: siguen en BS3 con su propio `css/bootstrap.css` y `js/bootstrap.min.js`, que se
  borran al cerrarla.
- Task 6 (un solo layout BS5): según la memoria del 2026-12-15, pendiente de validación del usuario.

**Documentos de Futuros Clientes**
- El registro se creó con id `0`: hay que decidir cómo se genera el id (el siguiente podría chocar con él).
- ws-web contesta «¡Listo! Visita guardada.» también para documentos.
- `DU_NM` (nombre original del fichero) no se envía: la descarga sale sin extensión.
- `storage/app/documental/` (copias locales de los documentos subidos) no está en `.gitignore`.

**En gsBase (lado del usuario)**
- `VI_NOMC` con `VI_TIPC='F'` trae el nombre del cliente con el mismo código en lugar del lead (`fclientes.FC_DENO`).
- Textos que devuelve gsBase/ws-web con el tono de la aplicación (tuteando).

**Beta B2B (2026-12-18)**
- **Datos de demostración**: `B2B_DEMO=true` solo en el `.env` local de la beta. En producción, `false` (es el valor por
  defecto) y quitar `App\Services\B2bDemo` cuando tilepeak tenga pedidos y stock.
- tilepeak no tiene pedidos (`a_pedidos_web` vacío) ni stock (solo el artículo comodín `0000000`): Mis pedidos, su
  detalle y Stock **solo se han visto con datos de ejemplo y con el gsBase falso**, nunca con respuestas reales.
- Formato real de `a_pedidos_web` y `a_ver_pedidos_web` sin comprobar: textos de «estado» (el panel agrupa por
  «parcial» / «servid» / resto), formato de la fecha (se leen dd/mm/aaaa, dd-mm-aaaa y dd/mm/aa) y codificación de
  los acentos (se supone ISO-8859-1, como el resto de gsBase).
- D4: `a_listacli_web` con el código de vendedor (`01`) devuelve una lista; confirmar que son solo sus clientes. Con
  `''` (administrador) devuelve todos.
- D6: las barras de oportunidades y visitas pendientes son cifras fijas simuladas.
- Stock: `usuario` va con el cliente activo o vacío; en tilepeak la respuesta es la misma en los dos casos. Las
  unidades llegan como «0.0 uds» (con el texto): revisar cómo se pintan con datos reales.
- Pinchar la tarta sin cliente elegido abre el selector de cliente (los datos de ejemplo no son de nadie).
- Revisión final de la beta (2026-12-18), pendiente:
  - Parámetros con forma de lista (`?desde[]=x`, `?texto[]=x`, `codigo[]=…`) dan un 500 en `/pedidos`, `/stock`,
    `/inicio/datos` y `/b2b/cliente`: leerlos con `$request->string(...)`.
  - Un error de gsBase (sin conexión) se ve como «no hay datos» (o, con `B2B_DEMO`, como datos de ejemplo): avisar con
    `ConexGsbase::$ultimoError`.
  - Los estilos del buscador de DataTables (`.dataTables_filter`) se aplican a todas las tablas del CRM: limitarlos a
    las del B2B.
  - Faltan tests: `/pedidos` con error de gsBase, y que un POST rechazado no cambie un cliente activo ya elegido.
  - El cliente activo se mantiene al cambiar de ejercicio (`/select_bd`).
  - `public/js/scripts.js` se carga sin `?v=`: al desplegar, forzar recarga para que llegue el arreglo del menú.

**Antes de producción**
- Rotar la contraseña de `__*webuser` (está en el historial de ay-obras-nuvol, ay_CRM y este repo).
- `.env.example` con los valores de producción (8124, amplya-gestion, gsges_amp).
- Altcha: HTTPS (`crypto.subtle`) y `ALTCHA_HMAC_KEY` en el `.env` del servidor.
- Recuperar contraseña: SMTP de producción configurado y probado.
- `amplya_administrator` con contraseña real.
- `APP_DEBUG=true` / `APP_ENV=local` en la producción actual de tile; `public/webservice` inseguro en ay-obras-nuvol.
- Al desplegar: `php artisan view:clear`.

## Dudas abiertas

- **D1** `cod_vendedor`: ¿cuándo estará en `a_valida_usuario` de tilepeak? ¿Qué hacemos con un usuario sin
  `cod_vendedor` o con un valor distinto de XX/dos dígitos: solo CRM, o no entra?
- **D2** `amplya_administrator` sin contraseña: ¿es un usuario de gsBase con contraseña vacía (lo valida
  `a_valida_usuario`) o un acceso que hace Laravel? Recomendado: usuario de gsBase; si es Laravel, solo con `APP_ENV=local`.
- **D3** ¿El administrador (XX) también ve el CRM (Visitas, Futuros Clientes) de todos los vendedores?
- **D4** `a_listacli_web` hoy recibe el código web del comercial (`COMERS16`). Con `cod_vendedor = '16'`, ¿qué se le pasa?
  ¿Y para XX (todos los clientes)?
- **D5** ¿Gestora del B2B = la del login (tilepeak)? En tilepeak `web_client` existe pero no hay ofertas.
- **D6** ¿Qué es una "oportunidad de negocio" en datos: Futuros Clientes en algún estado, o visitas de algún tipo?
  ¿"Visita pendiente" = visita con estado pendiente y fecha ≥ hoy del vendedor?
- **D7** Logotipo: ¿uno para toda la aplicación o uno por gestora?
- **D9** "Mostrar los datos del vendedor": ¿qué datos (nombre, zona, teléfono…) y de qué acción salen? ¿Puede devolverlos `a_valida_usuario` junto a `cod_vendedor`?
- **D8** ¿Seguimos con las marcas por dominio del B2B (`pedidos.oficina.site`, `absolutceramics…`) o se sustituyen por el logo del administrador?
