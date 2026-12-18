# Beta: inicio integrado CRM + B2B, Mis pedidos y Stock — plan de implementación

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Que el lunes 21/12/2026 la beta se vea como una sola aplicación: inicio con panel, menú con todo el B2B, cliente activo, y Mis pedidos y Stock funcionando contra gsBase (con datos de ejemplo marcados mientras tilepeak no tenga datos).

**Architecture:** Un servicio `B2bGsbase` habla con gsBase (ventana `web_client`) y parsea; `B2bDemo` da datos de ejemplo deterministas; `B2bDatos` decide real o ejemplo según `config('b2b.demo')`. `ClienteActivo` guarda en la sesión el cliente elegido (solo si es del vendedor). Controladores y vistas Blade nuevos con el diseño Bootstrap 5 del CRM; el panel de inicio pide sus datos por AJAX a `DashboardDatos`.

**Tech Stack:** Laravel 13, PHP 8, Blade + Bootstrap 5.3.3 + Bootstrap Icons + jQuery (ya en `public/`), DataTables (ya en `public/js`), Chart.js 4 (nuevo, en `public/vendor`), PHPUnit con el gsBase falso.

**Spec:** `docs/superpowers/specs/2026-12-18-beta-inicio-b2b-design.md`

## Global Constraints

- gsBase: `(new ConexGsbase())->request_gsBase('web_client', $accion, $arg, FALSE)`; la respuesta `'-2'` es «vacío» (el error, si lo hay, en `ConexGsbase::$ultimoError`). Nunca lanzar un 500 por una respuesta vacía o con error.
- No consultar la gestora `amplya`. Todo contra la gestora del login (tilepeak).
- `config('b2b.demo')` = `(bool) env('B2B_DEMO', false)`; `.env.example` lleva `B2B_DEMO=false`. Todo dato de ejemplo se ve con el aviso exacto «Datos de demostración».
- El filtro por vendedor va en el servidor: un vendedor solo fija como cliente activo uno que devuelva `a_listacli_web` con su código; el administrador (`es_admin`, `cod_vendedor` `XX`) usa `''` y ve todos.
- Textos tuteando, tono cercano. Fechas en pantalla dd/mm/aaaa. Importes `number_format($n, 2, ',', '.') . ' €'`, pesos `… ' Kg'`.
- Sin CDN: Chart.js se copia en `public/vendor/chartjs-4.4.7/chart.umd.min.js`.
- Rutas nuevas dentro del grupo `Route::middleware(['auth', 'check.role:admin', 'check.ejercicio'])` de `routes/web.php`.
- Vistas: `@extends('layouts.marco')` + `@include('layouts.menu')`, como `layouts/inicio.blade.php`.
- Tests: `vendor/bin/phpunit`; la suite entera (159 tests hoy) tiene que seguir en verde al final de cada tarea.
- Commits en `migracion/bootstrap-5` terminando con `Co-Authored-By: Claude Opus 5.5 <noreply@anthropic.com>`. **Push solo tras probar en `:8003` y con el OK del usuario.**

## Review Focus

1. Un vendedor manda por POST el código de un cliente que no es suyo → 403 «Ese cliente no es de tu cartera.» y la sesión no cambia (Tarea 3).
2. Se abre `/pedidos/{id}` de un pedido de otro cliente (gsBase contesta `Hack`) → 404, nunca datos de ejemplo en su lugar (Tarea 5).
3. Búsqueda de stock con signos (`; " % ' ,`) → se limpian antes de ir a gsBase; si solo había signos, no se llama a gsBase (Tarea 6).
4. Fechas inválidas en `?desde=`/`?hasta=` (`/pedidos`, `/inicio/datos`) → se ignoran (o se usa el mes actual en el panel), nunca un 500 (Tareas 5 y 7).
5. gsBase responde con error (texto tras el separador) en `a_pedidos_web` o `a_stock_disponible` → la pantalla se ve (vacía o con ejemplo según `demo`), sin 500 (Tareas 1 y 6).

---

## Mapa de ficheros

| Fichero | Qué hace |
|---|---|
| `tests/Support/fake_gsbase.php` | + escenario `web_client` |
| `app/Services/B2bGsbase.php` | llamadas a `web_client` y parseo |
| `config/b2b.php`, `.env.example` | ajuste `demo` |
| `app/Services/B2bDemo.php` | datos de ejemplo deterministas |
| `app/Services/B2bDatos.php` | real o ejemplo + filtro de pedidos |
| `app/Services/ClienteActivo.php` | cliente activo en sesión |
| `app/Http/Controllers/B2bClienteController.php` | lista, fijar, quitar cliente |
| `app/Http/Controllers/PedidosController.php` | Mis pedidos |
| `app/Http/Controllers/StockController.php` | Stock |
| `app/Http/Controllers/ProximamenteController.php` | páginas «Próximamente» |
| `app/Services/DashboardDatos.php` | datos del panel |
| `app/Http/Controllers/inicioController.php` | + `datos()` |
| `resources/views/layouts/menu.blade.php` | menú nuevo + pastilla de cliente |
| `resources/views/b2b/_modal_cliente.blade.php` | modal de elegir cliente |
| `resources/views/b2b/_aviso_demo.blade.php` | aviso «Datos de demostración» |
| `resources/views/b2b/pedidos.blade.php`, `pedido.blade.php`, `stock.blade.php`, `proximamente.blade.php` | pantallas |
| `resources/views/layouts/inicio.blade.php` | panel |
| `public/js/b2b.js`, `public/css/custom.css` | modal de cliente, panel, impresión |
| `tests/Feature/B2bGsbaseTest.php`, `B2bDemoTest.php`, `ClienteActivoTest.php`, `MenuB2bTest.php`, `PedidosTest.php`, `StockTest.php`, `InicioPanelTest.php` | tests |

---

### Task 1: gsBase falso `web_client` + servicio `B2bGsbase`

**Files:**
- Modify: `tests/Support/fake_gsbase.php`
- Create: `app/Services/B2bGsbase.php`
- Test: `tests/Feature/B2bGsbaseTest.php`

**Interfaces:**
- Produces (tipos usados en todo el plan):
  - `Cliente = array{codigo: string, nombre: string}`
  - `Pedido = array{numero: string, fecha: string, estado: string, grupo: 'realizado'|'parcial'|'servido', importe: float, peso: float}`
  - `Detalle = array{numero: string, comentario: string, lineas: list<array{codigo, descripcion, cantidad, precio, dto, palets, cajas, piezas: string, importe: float, peso: float}>, total: array{importe: float, peso: float}}`
  - `Articulo = array{codigo: string, nombre: string, ean: string, tono: string, unidades: string}`
  - `B2bGsbase::clientes(?string $vendedor): list<Cliente>` — `a_listacli_web` con `$vendedor ?? ''`; filas por `\t`, `codigo;nombre`; descarta códigos que empiezan por `COMERS`.
  - `B2bGsbase::pedidos(string $cliente): list<Pedido>` — `a_pedidos_web($cliente)`; filas por `\t`, columnas por `,` (0 nº, 1 fecha, 2 estado, 3 importe, 4 peso); descarta la fila con fecha vacía (totales).
  - `B2bGsbase::pedido(string $cliente, string $id): array|false|null` — `a_ver_pedidos_web("{$cliente};{$id};")`; `'Hack'` → `false`; vacío → `null`; si no, `Detalle` (trozo 0 = comentario con `#` → `"\n"`; línea con código vacío = totales, columnas 8 y 9).
  - `B2bGsbase::stock(string $texto, bool $porTonos, string $usuario): list<Articulo>` — `a_stock_disponible` con `json_encode(['consulta_web' => limpiarBusqueda($texto), 'parametro' => $porTonos ? 0 : 1, 'usuario' => $usuario])`; líneas por `\n`, columnas por `\t` (`explode("\t", $l, 6)`), descarta líneas con < 4 columnas; si `limpiarBusqueda($texto) === ''` devuelve `[]` sin llamar.
  - `B2bGsbase::grupoEstado(string $estado): string` (static) — minúsculas; contiene `parcial` → `parcial`; contiene `servid` → `servido`; otro → `realizado`.
  - `B2bGsbase::limpiarBusqueda(string $t): string` (static) — quita `# & ; ! " $ % ' ( ) * + , - . / : < = > ? [ \ ] ^ _ \` { | } ~` y hace trim.
  - Escenario del gsBase falso: `'web_client' => [acción => [clave => respuesta]]`, clave = argumento tal cual (para `a_stock_disponible`, el `consulta_web` del JSON); sin clave → respuesta vacía. `'web_client_errores' => [acción => texto]` → contesta `"{$sep}{$texto}"`. Cada orden se sigue anotando en `log_peticiones`.

- [ ] **Step 1: Write the failing tests** (`B2bGsbaseTest`, usa `GsbaseFalso`, entra con `loginGsbase()` y luego llama a `app(B2bGsbase::class)`)

```php
public function test_clientes_del_vendedor_sin_filas_comers(): void
{   // web_client.a_listacli_web['01'] = "ES00018;AZTECA PRODUCTS\tCOMERS01;Comercial\tES00021;KALE"
    $this->assertSame([['codigo'=>'ES00018','nombre'=>'AZTECA PRODUCTS'],['codigo'=>'ES00021','nombre'=>'KALE']], $b2b->clientes('01'));
}
public function test_administrador_pide_la_lista_con_codigo_vacio(): void   // clientes(null) → la clave '' del escenario
public function test_pedidos_parsea_y_descarta_la_fila_de_totales(): void
{   // a_pedidos_web['ES00018'] = "P001,01/12/2026,Pendiente,1200.50,800,x\tP002,05/12/2026,Parcialmente servido,300,90,x\t,,,1500.50,890,"
    $this->assertCount(2, $p);
    $this->assertSame(['numero'=>'P001','fecha'=>'01/12/2026','estado'=>'Pendiente','grupo'=>'realizado','importe'=>1200.5,'peso'=>800.0], $p[0]);
    $this->assertSame('parcial', $p[1]['grupo']);
}
public function test_pedido_hack_es_false_y_vacio_es_null(): void
public function test_pedido_parsea_comentario_lineas_y_totales(): void
{   // "Primera#Segunda\tA1,Gres 60x60,10,20.5,0,1,2,3,205,300\t,Total,,,,,,,205,300"
    $this->assertSame("Primera\nSegunda", $d['comentario']);
    $this->assertSame('A1', $d['lineas'][0]['codigo']);
    $this->assertSame(['importe'=>205.0,'peso'=>300.0], $d['total']);
}
public function test_stock_limpia_el_texto_y_manda_el_json(): void
{   // stock('porce;"lana%', true, 'ES00018') → en el log: a_stock_disponible|web_client con "consulta_web":"porcelana","parametro":0,"usuario":"ES00018"
}
public function test_stock_sin_texto_util_no_llama_a_gsbase(): void        // stock(';;%', …) → [] y el log no tiene a_stock_disponible
public function test_error_de_gsbase_devuelve_lista_vacia(): void           // web_client_errores.a_pedidos_web = 'Fallo' → pedidos() === []
public function test_grupo_estado(): void                                   // 'Servido'→servido, 'PARCIAL'→parcial, 'Pendiente'→realizado, ''→realizado
```

- [ ] **Step 2: Run** `vendor/bin/phpunit tests/Feature/B2bGsbaseTest.php` — Expected: FAIL (`Class "App\Services\B2bGsbase" not found`).
- [ ] **Step 3: Ampliar `fake_gsbase.php`** con el escenario `web_client` / `web_client_errores` (documentarlo en el comentario de cabecera, como los demás).
- [ ] **Step 4: Implementar `B2bGsbase`** con las firmas de arriba. Respuesta `'-2'` o `''` → vacío.
- [ ] **Step 5: Run** el test y la suite entera — Expected: PASS.
- [ ] **Step 6: Commit** `git add tests/Support/fake_gsbase.php app/Services/B2bGsbase.php tests/Feature/B2bGsbaseTest.php && git commit -m "B2B: servicio B2bGsbase (clientes, pedidos, detalle y stock de web_client)"`

---

### Task 2: datos de ejemplo y decisión real/ejemplo

**Files:**
- Create: `config/b2b.php`, `app/Services/B2bDemo.php`, `app/Services/B2bDatos.php`
- Modify: `.env.example` (añadir `B2B_DEMO=false` con un comentario: «true solo para la beta: datos de ejemplo cuando gsBase no devuelve nada»), `.env` local (`B2B_DEMO=true`, sin commitear)
- Test: `tests/Feature/B2bDemoTest.php`

**Interfaces:**
- Consumes: `B2bGsbase` y los tipos de la Tarea 1.
- Produces:
  - `B2bDemo::pedidos(): list<Pedido>` — 12 pedidos `D26001`…`D26012`; fecha = hoy menos `[0,1,2,4,6,9,15,22,30,41,55,70]` días (formato dd/mm/aaaa); estados en ciclo `Pendiente`, `Parcialmente servido`, `Servido` (así los tres grupos tienen 4); importes y pesos fijos distintos de 0.
  - `B2bDemo::pedido(string $id): ?array` — `Detalle` de uno de esos 12 (3–5 líneas de artículos del catálogo, totales = suma de líneas); `null` si el id no es de los 12.
  - `B2bDemo::stock(string $texto): list<Articulo>` — catálogo fijo de ~25 artículos cerámicos (gres, porcelánico, pasta blanca, rodapié…; formatos 60x60, 30x60, 120x120…), filtrado sin distinguir mayúsculas ni acentos por código o nombre; texto vacío → `[]`.
  - `B2bDatos::pedidos(string $cliente): array{filas: list<Pedido>, demo: bool}` — reales si hay; si no y `config('b2b.demo')`, `B2bDemo::pedidos()` con `demo=true`; si no, `[]`, `demo=false`.
  - `B2bDatos::pedido(string $cliente, string $id): ?array` — `Detalle + ['demo' => bool]`; real `false` (Hack) → `null` **sin** probar el ejemplo; real `null` + demo → `B2bDemo::pedido($id)`.
  - `B2bDatos::stock(string $texto, bool $porTonos, string $usuario): array{filas: list<Articulo>, demo: bool}` — cuenta como vacío también la respuesta que solo trae el código `0000000`; si `limpiarBusqueda($texto) === ''`, `['filas'=>[], 'demo'=>false]`.
  - `B2bDatos::filtrarPedidos(array $pedidos, ?string $grupo, ?Carbon $desde, ?Carbon $hasta): array` (static) — por `grupo` si viene; por fecha (inclusive) si viene el límite; un pedido cuya fecha no se pueda leer (`d/m/Y`, `d-m-Y`, `d/m/y`) se queda.

- [ ] **Step 1: Write the failing tests**

```php
public function test_demo_tiene_doce_pedidos_cuatro_por_grupo_y_siempre_los_mismos(): void
public function test_demo_detalle_suma_sus_lineas(): void                    // total.importe == sum(lineas.importe)
public function test_demo_stock_busca_sin_acentos_ni_mayusculas(): void     // stock('PORCELANICO') no vacío y todos contienen "porcel" (normalizado)
public function test_datos_usa_los_reales_cuando_hay(): void                 // gsBase con 1 pedido → demo=false, 1 fila
public function test_datos_usa_el_ejemplo_si_gsbase_no_trae_nada_y_demo_activo(): void  // config(['b2b.demo'=>true]) → demo=true, 12 filas
public function test_datos_vacio_si_demo_apagado(): void                     // demo=false, []
public function test_pedido_ajeno_nunca_cae_en_el_ejemplo(): void           // Hack + demo activo → null
public function test_stock_solo_comodin_cuenta_como_vacio(): void            // "0000000\tARTICULO COMODIN\t\t\t0.0" + demo → demo=true
public function test_filtrar_por_grupo_y_fechas(): void                      // grupo 'servido' + rango; fecha ilegible se queda
```

- [ ] **Step 2: Run** `vendor/bin/phpunit tests/Feature/B2bDemoTest.php` — Expected: FAIL.
- [ ] **Step 3: Implementar** `config/b2b.php`, `B2bDemo`, `B2bDatos` con las firmas de arriba.
- [ ] **Step 4: Run** test + suite — Expected: PASS.
- [ ] **Step 5: Commit** `git add config/b2b.php .env.example app/Services/B2bDemo.php app/Services/B2bDatos.php tests/Feature/B2bDemoTest.php && git commit -m "B2B: datos de ejemplo marcados cuando gsBase no devuelve nada (B2B_DEMO)"`

---

### Task 3: cliente activo

**Files:**
- Create: `app/Services/ClienteActivo.php`, `app/Http/Controllers/B2bClienteController.php`, `resources/views/b2b/_modal_cliente.blade.php`, `public/js/b2b.js`
- Modify: `routes/web.php`, `resources/views/layouts/menu.blade.php` (pastilla), `resources/views/layouts/marco.blade.php` (cargar `js/b2b.js` tras `scripts.js` e incluir el modal si `Auth::check()`), `public/css/custom.css`
- Test: `tests/Feature/ClienteActivoTest.php`

**Interfaces:**
- Consumes: `B2bGsbase::clientes()`, `AmbitoVendedor::vendedor()` (null = administrador).
- Produces:
  - `ClienteActivo::actual(): ?array` (`Cliente`, de `session('b2b_cliente')`)
  - `ClienteActivo::fijar(string $codigo): bool` — busca el código en `clientes(vendedor())`; si está, guarda `['codigo','nombre']` y devuelve `true`; si no, `false` y no toca la sesión.
  - `ClienteActivo::quitar(): void`
  - Rutas: `GET /b2b/clientes` → JSON `list<Cliente>`; `POST /b2b/cliente` (`codigo`) → JSON `{ok: true, cliente}` o 403 `{error: 'Ese cliente no es de tu cartera.'}`; `POST /b2b/cliente/quitar` → JSON `{ok: true}`.
  - Pastilla en la barra (antes de la cuenta atrás): `<a href="#" class="nav-link nav-client-pill" id="cliente-activo" data-bs-toggle="modal" data-bs-target="#modal-cliente">` con `bi-shop` y «Cliente: {nombre}» o «Elige cliente».
  - Modal `#modal-cliente`: buscador (`#modal-cliente-buscar`) que filtra la lista en el navegador; clic en un cliente → POST → recarga la página; botón «Quitar cliente».
  - JS: `window.abrirSelectorCliente()` para que otras pantallas lo abran.

- [ ] **Step 1: Write the failing tests**

```php
public function test_lista_de_clientes_del_vendedor(): void          // GET /b2b/clientes → JSON con ES00018 y ES00021; log con a_listacli_web|web_client + '01'
public function test_administrador_ve_todos(): void                   // cod_vendedor 'XX' → pide con ''
public function test_fijar_un_cliente_propio_lo_guarda_y_se_ve_en_la_barra(): void
{   $this->postJson('/b2b/cliente', ['codigo'=>'ES00018'])->assertOk();
    $this->get('/inicio')->assertSee('Cliente: AZTECA PRODUCTS');
}
public function test_fijar_un_cliente_ajeno_da_403_y_no_cambia_nada(): void
{   $this->postJson('/b2b/cliente', ['codigo'=>'ES99999'])->assertStatus(403)->assertJson(['error'=>'Ese cliente no es de tu cartera.']);
    $this->assertNull(session('b2b_cliente'));
}
public function test_quitar_cliente(): void                           // después, la barra dice «Elige cliente»
public function test_sin_login_no_hay_lista(): void                   // GET /b2b/clientes sin login → redirect /login (o 401 en JSON)
```

- [ ] **Step 2: Run** `vendor/bin/phpunit tests/Feature/ClienteActivoTest.php` — Expected: FAIL (404 en `/b2b/clientes`).
- [ ] **Step 3: Implementar** servicio, controlador, rutas, pastilla, modal, `b2b.js` y estilo `.nav-client-pill` (mismo aspecto que `.nav-badge-pill`, nombre recortado con `text-overflow: ellipsis` a 220px).
- [ ] **Step 4: Run** test + suite — Expected: PASS.
- [ ] **Step 5: Commit** `git add app/Services/ClienteActivo.php app/Http/Controllers/B2bClienteController.php resources/views/b2b/_modal_cliente.blade.php public/js/b2b.js routes/web.php resources/views/layouts/menu.blade.php resources/views/layouts/marco.blade.php public/css/custom.css tests/Feature/ClienteActivoTest.php && git commit -m "B2B: cliente activo elegido en la barra (solo clientes del vendedor)"`

---

### Task 4: menú B2B y páginas «Próximamente»

**Files:**
- Create: `app/Http/Controllers/ProximamenteController.php`, `resources/views/b2b/proximamente.blade.php`
- Modify: `resources/views/layouts/menu.blade.php`, `routes/web.php`
- Test: `tests/Feature/MenuB2bTest.php`

**Interfaces:**
- Produces:
  - Menú izquierdo, en este orden: Inicio (`/inicio`), CRM (`/crm`, solo si hoy se muestra), Catálogo (`/proximamente/catalogo`), Ofertas (`/proximamente/ofertas`), Mis pedidos (`/pedidos`), Stock (`/stock`); la opción de la página actual con `active` (`request()->is(...)`). Enlaces con `url()` (hoy `href="crm"` es relativo: corregirlo).
  - La pastilla del usuario pasa a dropdown: Vencimientos y facturas (`/proximamente/vencimientos`), Estadísticas (`/proximamente/estadisticas`).
  - `GET /proximamente/{seccion}`, `seccion` ∈ `catalogo|ofertas|vencimientos|estadisticas` (otra → 404). Página: icono grande, título («Catálogo», «Ofertas», «Vencimientos y facturas», «Estadísticas»), texto «Lo estamos preparando. Muy pronto lo tendrás aquí.» y botón «Volver al inicio».

- [ ] **Step 1: Write the failing tests**

```php
public function test_el_menu_tiene_todas_las_opciones_del_b2b(): void   // GET /inicio → assertSeeInOrder(['Inicio','CRM','Catálogo','Ofertas','Mis pedidos','Stock']) y assertSee('Vencimientos y facturas'), ('Estadísticas')
public function test_proximamente_de_cada_seccion(): void               // las 4 → 200 con su título y «Lo estamos preparando»
public function test_seccion_desconocida_da_404(): void                 // /proximamente/otra → 404
```

- [ ] **Step 2: Run** `vendor/bin/phpunit tests/Feature/MenuB2bTest.php` — Expected: FAIL.
- [ ] **Step 3: Implementar** menú, ruta, controlador y vista.
- [ ] **Step 4: Run** test + suite (ojo: `Bootstrap5VistasTest` y `CrmRutasTest` miran el menú; si fallan por el cambio de `href="crm"` a `url('/crm')`, ajustar la aserción, no el menú) — Expected: PASS.
- [ ] **Step 5: Commit** `git add app/Http/Controllers/ProximamenteController.php resources/views/b2b/proximamente.blade.php resources/views/layouts/menu.blade.php routes/web.php tests/Feature/MenuB2bTest.php && git commit -m "Menú con todo el B2B; lo que falta, en «Próximamente»"`

---

### Task 5: Mis pedidos

**Files:**
- Create: `app/Http/Controllers/PedidosController.php`, `resources/views/b2b/pedidos.blade.php`, `resources/views/b2b/pedido.blade.php`, `resources/views/b2b/_aviso_demo.blade.php`
- Modify: `routes/web.php`, `public/css/custom.css` (`@media print`: oculta `.unified-topbar`, cabecera/pie del marco y `.no-print`)
- Test: `tests/Feature/PedidosTest.php`

**Interfaces:**
- Consumes: `ClienteActivo::actual()`, `B2bDatos::pedidos()`, `B2bDatos::pedido()`, `B2bDatos::filtrarPedidos()`, `FechaGsbase`-style parse de dd/mm/aaaa.
- Produces:
  - `GET /pedidos?estado=&desde=&hasta=` — sin cliente activo: «Elige un cliente para ver sus pedidos» + botón que llama a `abrirSelectorCliente()` (y se abre solo al cargar). Con cliente: título «Mis pedidos · {nombre}», filtros (select estado: Todos/Realizados/Parcialmente servidos/Servidos; desde/hasta con el datepicker del CRM), tabla DataTables (buscador del navegador) con nº, fecha, estado (badge: realizado `bg-secondary`, parcial `bg-warning text-dark`, servido `bg-success`), importe, peso y botón «Ver». `estado` fuera de los tres valores o fechas ilegibles se ignoran. Sin filas: «No hay pedidos con estos filtros».
  - `GET /pedidos/{id}` — sin cliente activo → redirect `/pedidos`; `B2bDatos::pedido()` null → 404 «Ese pedido no está entre los de este cliente.»; si no, cabecera (nº, cliente), comentario, tabla de líneas (Código, Descripción, Cant. m², Precio, Dto %, Palets, Cajas, Piezas, Importe, Peso), fila de totales, botones «Volver» e «Imprimir» (`window.print()`).
  - `_aviso_demo`: `@if($demo)` alerta `alert-warning` con `bi-info-circle` y «Datos de demostración: gsBase todavía no tiene datos para mostrar aquí.»

- [ ] **Step 1: Write the failing tests**

```php
public function test_sin_cliente_activo_pide_elegirlo(): void
public function test_lista_los_pedidos_reales_del_cliente_activo(): void      // assertSee('P001'), assertDontSee('Datos de demostración')
public function test_filtra_por_estado(): void                                // ?estado=parcial → ve P002, no P001
public function test_estado_y_fechas_raros_no_rompen(): void                  // ?estado=xx&desde=zz → 200 con los dos pedidos
public function test_sin_pedidos_y_demo_activo_muestra_el_ejemplo_marcado(): void  // ve D26001 y 'Datos de demostración'
public function test_detalle_del_pedido(): void                               // /pedidos/P001 → líneas, totales «205,00 €», botón Imprimir
public function test_pedido_de_otro_cliente_da_404(): void                    // a_ver_pedidos_web 'ES00018;P999;' → 'Hack', con demo activo → 404
public function test_detalle_sin_cliente_activo_vuelve_a_la_lista(): void
```

- [ ] **Step 2: Run** `vendor/bin/phpunit tests/Feature/PedidosTest.php` — Expected: FAIL.
- [ ] **Step 3: Implementar** controlador, rutas, vistas, aviso y CSS de impresión.
- [ ] **Step 4: Run** test + suite — Expected: PASS.
- [ ] **Step 5: Commit** `git add app/Http/Controllers/PedidosController.php resources/views/b2b/pedidos.blade.php resources/views/b2b/pedido.blade.php resources/views/b2b/_aviso_demo.blade.php routes/web.php public/css/custom.css tests/Feature/PedidosTest.php && git commit -m "B2B: Mis pedidos del cliente activo, con detalle e impresión"`

---

### Task 6: Stock

**Files:**
- Create: `app/Http/Controllers/StockController.php`, `resources/views/b2b/stock.blade.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/StockTest.php`

**Interfaces:**
- Consumes: `B2bDatos::stock()`, `ClienteActivo::actual()`, `_aviso_demo`.
- Produces: `GET /stock?texto=&tonos=1` — formulario (texto, casilla «Por tonos», botón Buscar). Sin texto útil: «Escribe parte del nombre o del código para buscar» y no se llama a gsBase. Con resultados: tabla Código, Nombre, EAN, Tono/Calibre, Uds. disponibles (alineado a la derecha). Sin resultados: «No hemos encontrado artículos con esa búsqueda». `usuario` = código del cliente activo o `''` *(comprobar en vivo en la Tarea 8 qué contesta tilepeak con `''`; si exige usuario, usar el primer cliente de la lista del vendedor y anotarlo en la fase 9)*.

- [ ] **Step 1: Write the failing tests**

```php
public function test_sin_busqueda_no_llama_a_gsbase(): void            // log sin a_stock_disponible
public function test_busqueda_real(): void                              // web_client.a_stock_disponible['porcelana'] = "A1\tPorcelánico 60x60\t8400000000001\tT1/C2\t120" → ve 'Porcelánico 60x60'
public function test_busqueda_con_signos_se_limpia(): void              // texto 'porce;la"na' → consulta_web "porcelana"
public function test_solo_signos_no_llama(): void                       // texto ';%"' → no llama
public function test_tonos_manda_parametro_cero(): void                 // tonos=1 → "parametro":0
public function test_solo_comodin_y_demo_activo_muestra_ejemplo(): void // ve 'Datos de demostración'
public function test_error_de_gsbase_no_rompe(): void                   // web_client_errores.a_stock_disponible → 200
```

- [ ] **Step 2: Run** `vendor/bin/phpunit tests/Feature/StockTest.php` — Expected: FAIL.
- [ ] **Step 3: Implementar** controlador, ruta y vista.
- [ ] **Step 4: Run** test + suite — Expected: PASS.
- [ ] **Step 5: Commit** `git add app/Http/Controllers/StockController.php resources/views/b2b/stock.blade.php routes/web.php tests/Feature/StockTest.php && git commit -m "B2B: consulta de stock"`

---

### Task 7: inicio con el panel

**Files:**
- Create: `app/Services/DashboardDatos.php`, `public/vendor/chartjs-4.4.7/chart.umd.min.js` (descargado de `https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js`, con su `LICENSE.md` al lado)
- Modify: `app/Http/Controllers/inicioController.php` (+ `datos(Request $r)`), `routes/web.php`, `resources/views/layouts/inicio.blade.php`, `public/js/b2b.js`, `public/css/custom.css`
- Test: `tests/Feature/InicioPanelTest.php`

**Interfaces:**
- Consumes: `ClienteActivo::actual()`, `B2bDatos::pedidos()`, `B2bDatos::filtrarPedidos()`, `B2bDemo::pedidos()`.
- Produces:
  - `DashboardDatos::pedidosPorEstado(?array $cliente, Carbon $desde, Carbon $hasta): array{realizado: int, parcial: int, servido: int, demo: bool}` — con cliente: `B2bDatos::pedidos()`; sin cliente: `B2bDemo::pedidos()` con `demo=true` si `config('b2b.demo')`, si no todo 0 y `demo=false`.
  - `DashboardDatos::oportunidadesYVisitas(): array{meses: list<string>, oportunidades: list<int>, visitas: list<int>, demo: true}` — últimos 6 meses (`'jul'`…`'dic'`, en español, en minúscula), cifras fijas simuladas (D6).
  - `GET /inicio/datos?desde=dd/mm/aaaa&hasta=dd/mm/aaaa` → JSON `{pedidos: {realizado, parcial, servido, demo}, actividad: {meses, oportunidades, visitas, demo}, desde, hasta}`; fechas ilegibles o vacías → mes actual.
  - Vista: saludo actual; fila con dos tarjetas: izquierda «Pedidos» (canvas `#grafico-pedidos` tipo `pie`, leyenda a la derecha, campos desde/hasta con el mes actual, tres casillas con los estados; al cambiar algo se vuelve a pedir `/inicio/datos` o se ocultan trozos; clic en un trozo → `/pedidos?estado={grupo}&desde=…&hasta=…`); derecha «Oportunidades y visitas» (canvas `#grafico-actividad`, barras agrupadas por mes). Etiqueta «Datos de demostración» en cada tarjeta cuyo `demo` sea true. Debajo, la tarjeta actual del CRM (Futuros clientes, Visitas) y una nueva «B2B» con Mis pedidos y Stock. Colores: realizado `#a8a29e`, parcial `#fb923c`, servido `#16a34a`; barras `#ea580c` y `#1c1917`.

- [ ] **Step 1: Write the failing tests**

```php
public function test_datos_del_panel_por_defecto_son_del_mes_actual(): void   // JSON desde = 01/mm/aaaa de hoy, hasta = último día
public function test_cuenta_por_estado_los_pedidos_del_cliente(): void        // cliente activo con P001 (realizado) y P002 (parcial) en el rango → {1,1,0, demo:false}
public function test_sin_cliente_y_demo_activo_usa_el_ejemplo(): void         // demo true y suma > 0
public function test_fechas_ilegibles_usan_el_mes_actual(): void
public function test_actividad_trae_seis_meses(): void                         // count(meses)==6, demo true
public function test_la_pagina_de_inicio_lleva_los_dos_graficos(): void        // assertSee('grafico-pedidos'), ('grafico-actividad'), ('chart.umd.min.js')
```

- [ ] **Step 2: Run** `vendor/bin/phpunit tests/Feature/InicioPanelTest.php` — Expected: FAIL.
- [ ] **Step 3: Descargar Chart.js** a `public/vendor/chartjs-4.4.7/` y comprobar `head -c 100` (debe empezar por el comentario de licencia de Chart.js).
- [ ] **Step 4: Implementar** `DashboardDatos`, `datos()`, ruta (dentro del grupo con middleware), vista, JS del panel en `b2b.js` (solo se ejecuta si existe `#grafico-pedidos`) y estilos.
- [ ] **Step 5: Run** test + suite — Expected: PASS.
- [ ] **Step 6: Commit** `git add app/Services/DashboardDatos.php public/vendor/chartjs-4.4.7 app/Http/Controllers/inicioController.php routes/web.php resources/views/layouts/inicio.blade.php public/js/b2b.js public/css/custom.css tests/Feature/InicioPanelTest.php && git commit -m "Inicio: panel de pedidos y actividad (simulado mientras no haya datos)"`

---

### Task 8: comprobación en vivo y fase 9

**Files:**
- Modify: `docs/superpowers/plans/2026-12-09-fusion-b2b-crm.md` (fases 2–5: lo hecho para la beta; fase 9: lo pendiente)

- [ ] **Step 1:** `php artisan view:clear` y arrancar `php artisan serve --port=8003` con `B2B_DEMO=true`; entrar en tilepeak como test.amplya (la contraseña la da el usuario).
- [ ] **Step 2:** Con Chromium headless (script CDP del scratchpad), capturas de: inicio sin cliente, modal de cliente, inicio con cliente, Mis pedidos (lista, filtro desde la tarta, detalle, vista de impresión), Stock (`porcelanico` y `a`), las 4 «Próximamente», y móvil (375 px) del inicio. Sin errores de JS en consola. Expected: ninguna pantalla vacía ni con error; «Datos de demostración» visible donde toca.
- [ ] **Step 3:** Comprobar en vivo qué devuelve `a_stock_disponible` con `usuario` `''` frente a un cliente; ajustar la Tarea 6 si hace falta.
- [ ] **Step 4:** Anotar en la fase 9: apagar `B2B_DEMO` en producción, D4, D6, valores reales de estado de `a_pedidos_web`, formato real de fecha de los pedidos, `usuario` de stock, y lo que no se haya podido probar.
- [ ] **Step 5:** Commit del plan general; parar el servidor de `:8003`; enseñar las capturas al usuario y **pedirle el OK antes del push**.
