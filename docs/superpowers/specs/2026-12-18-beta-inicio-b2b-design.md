# Beta del lunes 21/12/2026: inicio integrado CRM + B2B, Mis pedidos y Stock

Diseño aprobado el 18/12/2026 (opción A + C). Rama `migracion/bootstrap-5`.

## Para qué

El lunes 21/12 se presenta una beta del CRM + B2B. Lo que tiene que verse es **una sola
aplicación**: el comercial entra, ve su panel de inicio y pasa del CRM (visitas, futuros
clientes) a los pedidos y el stock de sus clientes sin cambiar de web. No hace falta que esté
todo el B2B; sí que se vea entero en el menú y que **Mis pedidos** y **Stock** funcionen.

## Objetivos

1. Menú superior con todo el B2B integrado: Inicio · CRM · Catálogo · Ofertas · Mis pedidos ·
   Stock; en el menú del usuario, Vencimientos y facturas y Estadísticas. Lo que no esté hecho
   abre una página «Próximamente» con el diseño del CRM.
2. Selector de **cliente activo** en la barra superior.
3. **Mis pedidos** y **Stock** conectados de verdad a gsBase (gestora del login, tilepeak).
4. **Inicio** con el panel de la fase 4 (simulado) y los accesos al CRM.

## Fuera del alcance (no objetivos)

Carrito, crear o editar pedidos (`a_calcula_web`, `a_graba_pedidos_web`), Catálogo, Ofertas,
Vencimientos y facturas, Estadísticas, selector de idioma. Quedan como «Próximamente».

## Lo que no puede pasar (anti-objetivos)

- Que en la demo salga una pantalla vacía o un error de gsBase.
- Que un vendedor vea pedidos de un cliente que no es suyo (el filtro va en el servidor, igual que
  en la fase 1).
- Que los datos de demostración lleguen a producción sin que nadie lo decida: se activan con un
  ajuste que por defecto está apagado y siempre se ven marcados como tal.

## Restricciones

- Laravel 13 + gsBase por socket (`ConexGsbase`), ventana `web_client`, argumentos de texto
  (`request_gsBase('web_client', acción, arg, FALSE)`); `-2` = respuesta vacía.
- En tilepeak hay clientes (`a_listacli_web`) pero no hay pedidos (`a_pedidos_web` → vacío), ni
  vencimientos, y el stock solo tiene el artículo comodín `0000000`.
- No se consulta la gestora `amplya`.
- Bootstrap 5, Bootstrap Icons y todo lo demás se sirve desde `public/vendor` (sin CDN): Chart.js
  también se copia ahí.
- Textos tuteando y en tono cercano.
- Pruebas con el gsBase falso (`tests/Support/fake_gsbase.php`); lo que no dé tiempo a probar va a
  la fase 9 del plan general.

## Enfoques considerados

| | Qué | A favor | En contra |
|---|---|---|---|
| A | Todo contra tilepeak; el usuario da de alta pedidos y artículos de prueba | Lo más real | Depende de que haya tiempo para meter datos |
| B | La parte B2B lee de otra gestora con datos (p. ej. `amplya`) | Datos de verdad | Son de otra empresa; no se pueden enseñar sin permiso |
| C | Conexión real; si gsBase no devuelve nada, datos de ejemplo marcados | La demo nunca sale vacía | Hay que apagarlo antes de producción |

**Elegido: A + C.** Todo conectado de verdad a tilepeak; mientras no haya datos, se ven datos de
ejemplo con la etiqueta «Datos de demostración». En cuanto gsBase devuelva datos, se ven los
reales.

## Diseño

### Datos de demostración

- `config/b2b.php` → `'demo' => (bool) env('B2B_DEMO', false)`. En `.env.example`,
  `B2B_DEMO=false`; en el `.env` local de la beta, `true`.
- Una clase `App\Services\B2bDemo` genera los datos de ejemplo **deterministas** (mismos datos en
  cada carga): ~12 pedidos repartidos en los tres estados y en los últimos 3 meses, con sus líneas, y
  un catálogo de ~25 artículos cerámicos (código, nombre, EAN, tono/calibre, unidades).
- Regla: con `demo` activo, si la respuesta real está vacía (o en stock solo trae el comodín
  `0000000`), se usan los de ejemplo y la vista muestra un aviso «Datos de demostración». Con `demo`
  apagado se ve la lista vacía con «No hay pedidos» / «No hemos encontrado artículos».

### Servicio `App\Services\B2bGsbase`

Envuelve `ConexGsbase` con ventana `web_client` y parsea:

- `clientes(?string $vendedor)`: `a_listacli_web` con el código del vendedor (`01`) o `''` si es
  administrador. Respuesta: filas separadas por tabulador, `código;nombre`. Devuelve
  `[['codigo','nombre'], ...]`; ignora las filas `COMERS..`.
- `pedidos(string $cliente)`: `a_pedidos_web(cliente)`. Filas por tabulador, columnas por coma:
  `0` nº pedido, `1` fecha, `2` estado, `3` importe, `4` peso, `5` acciones. La fila sin fecha es la
  de totales y se descarta.
- `pedido(string $cliente, string $id)`: `a_ver_pedidos_web("{cliente};{id};")`. Primer trozo =
  comentario (`#` = salto de línea); el resto, líneas `código, descripción, cantidad m², precio,
  dto %, palets, cajas, piezas, importe, peso`; la línea con código vacío es la de totales.
  `Hack` = el pedido no es de ese cliente → 404.
- `stock(string $texto, bool $porTonos, string $usuario)`: `a_stock_disponible` con
  `{"consulta_web", "parametro": porTonos ? 0 : 1, "usuario"}`; líneas por `\n`, columnas por
  tabulador: código, nombre, EAN, tono/calibre, unidades. El texto se limpia de los mismos signos
  que limpiaba el portal B2B.
- Estado → uno de los tres del panel: contiene «parcial» → `parcial`; contiene «servid» →
  `servido`; cualquier otro → `realizado`.

### Cliente activo

- En la barra superior, junto a la cuenta atrás: «Cliente: AZTECA PRODUCTS…» (o «Elige cliente»).
  Abre un modal con buscador sobre la lista de `clientes()` del vendedor (todos si es administrador).
- `POST /b2b/cliente` guarda `session('b2b_cliente') = ['codigo','nombre']` **solo si el código
  está en la lista de ese vendedor** (si no, 403 con aviso). `POST /b2b/cliente/quitar` lo borra.
- Mis pedidos sin cliente activo muestra «Elige un cliente para ver sus pedidos» y abre el modal.

### Mis pedidos (`GET /pedidos`, `GET /pedidos/{id}`)

- Lista del cliente activo: nº pedido, fecha, estado (etiqueta de color), importe y peso. Buscador
  por texto y filtro por estado (`?estado=realizado|parcial|servido`, que es a donde lleva la tarta
  del inicio), más rango de fechas opcional (`?desde=&hasta=`, dd/mm/aaaa).
- Detalle: cabecera del pedido, comentario, líneas, totales y botón Imprimir (`window.print()` con
  CSS de impresión). Sin editar.

### Stock (`GET /stock`)

- Buscador por descripción + casilla «Por tonos» y tabla: código, nombre, EAN, tono/calibre,
  unidades disponibles. Sin búsqueda no se llama a gsBase.
- No exige cliente activo: manda el código del cliente activo si lo hay y, si no, vacío *(decisión
  del constructor: comprobar en vivo qué espera `usuario`)*.

### Inicio (`/inicio`)

- Saludo actual + aviso «Datos de demostración» cuando corresponda.
- Columna izquierda: tarta (Chart.js) de pedidos **realizados / parcialmente servidos / servidos**
  con la leyenda al lado, rango de fechas (por defecto el mes actual) y casillas para cada estado.
  Al pinchar un trozo se abre Mis pedidos filtrado por ese estado y ese rango. Los datos salen de los
  pedidos del cliente activo (reales o de ejemplo); sin cliente activo, de los de ejemplo.
- Columna derecha: barras de **oportunidades de negocio** y **visitas pendientes**, simuladas (D6
  sin decidir).
- Debajo, los accesos actuales a Futuros clientes y Visitas.
- Clase `App\Services\DashboardDatos` con un método por gráfico; la página pide los datos por AJAX
  (`GET /inicio/datos?desde=&hasta=`) para que al cambiar fechas no se recargue.

### Menú y «Próximamente»

- `GET /proximamente/{seccion}` con `seccion` ∈ catalogo, ofertas, vencimientos, estadisticas →
  página con icono, título y «Lo estamos preparando».
- Las rutas nuevas van en el grupo `auth` + `check.role:admin` + `check.ejercicio`, como el CRM.

### Pruebas

Tests de feature con el gsBase falso ampliado para `web_client` (escenario `b2b` con clientes,
pedidos, detalle y stock por cliente): parseo, filtro por vendedor del cliente activo, Hack → 404,
modo demo encendido/apagado, filtro por estado, endpoint del panel. Comprobación en vivo en `:8003`
con Chromium (capturas) antes de cada push.

## Orden si el tiempo aprieta

1. Menú + Próximamente + cliente activo. 2. Mis pedidos. 3. Stock. 4. Inicio con el panel.
5. Pulido visual y comprobación en vivo.

## Decisiones que quedan para quien construye

Nombres de clases y vistas, contenido exacto de los datos de ejemplo, colores de los estados
(de la paleta Tile Peak), y qué manda Stock en `usuario` sin cliente activo.

## Para la fase 9

- Apagar `B2B_DEMO` en producción y quitar `B2bDemo` cuando haya datos.
- D4: confirmar que `a_listacli_web` con el código de vendedor devuelve solo sus clientes.
- D6: datos reales de oportunidades y visitas pendientes.
- Valores reales de «estado» que devuelve `a_pedidos_web`.
