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
- `GsbaseUserProvider`: leer `cod_vendedor` de `a_valida_usuario` y guardarlo en el usuario
  (`cod_vendedor`, `es_admin` = `'XX'`, `es_vendedor` = dos dígitos). Sin `cod_vendedor` válido → (pendiente D3).
- Middleware de inactividad (10 min) para todas las rutas con sesión; contador en la barra superior (como el B2B).
- Quitar cambio y recuperación de contraseña (`/recupera_pass`, `/envia_pass` del CRM; `Auth::routes()` deja abiertas `/register` y `/password/reset`; pestaña "Seguridad" del B2B no se porta) y las vistas sin uso (`layouts/fk_fclientes`, `layouts/app`, `welcome`, `inicio.blade.php` raíz, `auth/passwords/*`, `auth/register`).
- Usuario `amplya_administrator` (pendiente D2).
- Tests: el gsBase falso (`tests/Support/fake_gsbase.php`) devuelve `cod_vendedor`; casos XX, `07`, vacío/erróneo; caducidad a los 600 s.

### Fase 2 — Conexión B2B y "actuar como cliente"
- Servicio `App\Services\B2bGsbase` sobre la conexión del CRM (`miConexionGsbase`) para la ventana `web_client`
  (argumentos en texto, como en el B2B), con el mismo control de errores del logon.
- Selector de cliente activo: lista con `a_listacli_web` filtrada por vendedor (XX = todos; pendiente D4),
  cliente activo en sesión y visible en la barra superior; todas las consultas B2B usan ese cliente.
- Tests con el gsBase falso ampliado con las acciones `web_client` usadas.

### Fase 3 — Layout, menú e idiomas
- Menú del CRM ampliado: Inicio (dashboard), CRM, Catálogo, Ofertas, Mis pedidos, Stock.
- Menú del usuario: datos del vendedor (pendiente D9), Vencimientos y Facturas, Estadísticas de compra, idioma, cerrar sesión (sin contraseña).
- Traer `SetLocaleMiddleware`, `LocaleController` (`/lang/{locale}`) y `lang/*` del B2B; traducir login, layout y menús.
- Título/marca: sustituir el provisional "ay-cer-B2B" cuando se decida el nombre.

### Fase 4 — Dashboard de inicio (datos ficticios)
- Columna 1: tarta Chart.js con Pedidos realizados / parcialmente servidos / servidos, leyenda al lado,
  rango de fechas (por defecto el mes actual), checks para filtrar los tres estados, clic en un sector → Mis pedidos
  filtrado por ese estado.
- Columna 2: barras con Oportunidades de negocio y Visitas pendientes (pendiente D6; reales si están definidos, si no ficticios).
- Los datos salen de una clase `DashboardDatos` con métodos por gráfico, para cambiar ficticio → real sin tocar la vista.

### Fase 5 — Pantallas del B2B con la interfaz del CRM (una sub-fase y validación por pantalla; al ser ya BS5 se adaptan, no se rehacen)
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
