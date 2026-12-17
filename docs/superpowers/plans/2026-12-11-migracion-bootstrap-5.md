# Migración del CRM a Bootstrap 5 — Plan de implementación

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** todas las pantallas del CRM (repo `ay_cer-b2b-crm`) en Bootstrap 5.3 + Bootstrap Icons, con el mismo aspecto y comportamiento que hoy en Bootstrap 3.

**Architecture:** migración incremental con **dos layouts conviviendo**: `layouts/marco_bs5` (nuevo) y `layouts/marco` (BS3). Cada pantalla pasa a `marco_bs5` en su tarea, así ninguna pantalla queda rota entre tareas y cada tarea se puede validar y fusionar por separado. Un CSS/JS de compatibilidad cubre el JS compartido escrito para BS3 hasta la tarea 6, que lo corrige en origen, quita los layouts BS3 y deja Bootstrap en local (sin CDN).

**Tech Stack:** Laravel 13, Blade, Bootstrap 5.3.3, Bootstrap Icons 1.11.3, jQuery 3.1.1 (se mantiene), bootstrap-datepicker 1.6.4, DataTables 1.10.13, PHPUnit 12, Chromium sin interfaz para la prueba visual.

**Spec:** PoC validada por el usuario el 2026-12-11 (rama `poc/bootstrap-5`, commit `053c377`) y plan de fusión `docs/superpowers/plans/2026-12-09-fusion-b2b-crm.md`.

## Global Constraints

- Rama `migracion/bootstrap-5` (sale de `poc/bootstrap-5`). A `main` solo con validación del usuario.
- Cada tarea termina con: tests en verde, prueba en Chromium sin interfaz (consola sin errores nuevos, capturas BS3 vs BS5), **validación del usuario en :8003**, commit y push de la rama.
- Mismo aspecto que hoy: las diferencias aceptadas son las de la PoC (iconos Bootstrap Icons, flecha de select, botón de cierre `btn-close`, navbar BS5).
- Conversión con `tools/bs3to5.py` (reglas de la PoC, incluida `select.form-control` → `form-select`) + ajustes a mano de estructura (navbar, pestañas, orden del cierre en cabecera de modal).
- Fuera de alcance: cambios funcionales. Los fallos previos encontrados se listan y solo se arreglan si el usuario lo aprueba.
- No se migran vistas sin uso (se proponen para borrar en la fase 1): `layouts/fk_fclientes`, `layouts/app`, `welcome`, `inicio.blade.php` (raíz), `auth/passwords/*`, `auth/register`.

## Review Focus

1. Modales abiertos desde JS con `.modal()` sin argumentos: en BS5 no abren. Lo cubre `bs5-compat.js` hasta la tarea 6; al quitarlo, cada llamada debe pasar a `.modal('show')`.
2. Alertas generadas por JS con `data-dismiss="alert"`: deben seguir cerrándose (puente hasta la tarea 6).
3. Datepicker dentro de modales y del modal de búsqueda: debe verse por encima (z-index 1070 > modal 1055) y con el tamaño de BS3.
4. Imprimir / exportar a PDF y Excel desde Listados: el HTML que se guarda en sesión lleva ya marcado BS5; el PDF/Excel deben salir igual.
5. Menú en móvil (< 768 px): hamburguesa, despliegue y enlaces.

---

### Task 1: Layout BS5 definitivo + Visitas

**Files:**
- Create: `resources/views/layouts/marco_bs5.blade.php` (desde `poc_bs5/marco`), `resources/views/layouts/bs5/menu.blade.php`, `layouts/bs5/crm_menu.blade.php`, `layouts/bs5/formulario_busqueda.blade.php`, `errors/bs5/errors.blade.php`, `errors/bs5/errors-and-messages.blade.php`
- Create: `public/css/bs5-compat.css` (desde `poc_bs5.css`), `public/js/bs5-compat.js` (desde `poc_bs5.js`)
- Modify: `resources/views/layouts/visitas.blade.php` (pasa a ser la versión BS5 de la PoC)
- Modify: `app/Http/Controllers/visitasController.php`, `routes/web.php` (quitar interruptor `/poc-bs5`)
- Delete: `resources/views/poc_bs5/`, `public/css/poc_bs5/`, `public/js/poc_bs5/`
- Test: `tests/Feature/Bootstrap5VistasTest.php` (sustituye a `PocBootstrap5Test.php`)

**Interfaces:**
- Produces: `@extends('layouts.marco_bs5')`; parciales `layouts.bs5.menu`, `layouts.bs5.crm_menu`, `layouts.bs5.formulario_busqueda`, `errors.bs5.errors`, `errors.bs5.errors-and-messages`.
- Produces: `Bootstrap5VistasTest::rutasBs5(): array` (data provider: ruta → texto que debe aparecer); cada tarea añade sus rutas.

- [ ] **Step 1: Test** `test_pantalla_en_bootstrap_5(string $ruta)` con data provider `['/visitas']`: `assertOk`, ve `bootstrap@5.3.3`, no carga el `css/bootstrap.min.css` local, sin `data-toggle=`, `data-dismiss=`, `btn-default`, `form-group`, `class="close"`, `glyphicon `. Y `test_pantallas_bs3_siguen_en_bs3` con `['/fclientes', '/inicio', '/crm']` (ve `css/bootstrap.min.css`).
- [ ] **Step 2:** Ejecutar `vendor/bin/phpunit tests/Feature/Bootstrap5VistasTest.php` → FAIL (`/visitas` aún BS3 sin interruptor).
- [ ] **Step 3:** Mover los ficheros de la PoC a su sitio definitivo (git mv), actualizar `@extends/@include`, quitar interruptor y `vistaVisitas()`.
- [x] **Step 4:** Tests → PASS; suite completa → PASS.
- [ ] **Step 5:** Chromium: `/visitas` (consola, modales, pestañas, búsqueda, móvil) igual que en la PoC.
- [ ] **Step 6:** Validación del usuario en :8003 (`/visitas`). Commit + push.

### Task 2: Futuros Clientes

**Files:** Modify `resources/views/layouts/fclientes.blade.php` (1916 líneas, 28 modales, 10 fechas, pestañas). Test: añadir `/fclientes` al data provider y quitarlo de las BS3.

- [x] **Step 1:** Mover `/fclientes` al data provider BS5 → FAIL.
- [x] **Step 2:** `tools/bs3to5.py` sobre la vista + ajustes a mano (pestañas, CSS de pestañas/`li.active`, `.glyphicon` en `<style>`, `form-select` con altura del formulario). `@extends('layouts.marco_bs5')` y parciales `bs5`.
- [x] **Step 3:** Tests → PASS.
- [x] **Step 4:** Chromium: modales (documentación, presupuestos, visitas CRM, importar xlsx), pestañas, fechas, búsqueda, consola.
- [ ] **Step 5:** Validación del usuario (alta, modificación, documentos, listados, importar). Commit + push.

### Task 3: Ventana de selección de Visitas (`/clave_ajena/visitas`)

**Files:** Modify `resources/views/layouts/fk_visitas.blade.php` (547 líneas). Test: `/clave_ajena/visitas` al data provider.

- [x] **Step 1:** Data provider → FAIL. **Step 2:** conversión + ajustes. **Step 3:** Tests → PASS.
- [ ] **Step 4:** Chromium (hecho: carga sin errores, pestañas, búsqueda y selección de vendedor) + validación del usuario. Commit + push.
- Decidido por el usuario (2026-12-14): se mantiene la ventana y se abre desde las acciones de Futuros Clientes (botón por visita; "Volver" regresa al lead). Para ello: `?id=` en `/clave_ajena/visitas`, `/visitas` y `/fclientes`, alta/modificación decidida en el servidor (`Concerns/AbrirFichaPorId`) y "Nuevo" sin la consulta. Arregla además que un lead nuevo se enviaba a `POST /fclientes` (ruta inexistente). Tras la revisión del usuario, `/clave_ajena/visitas` muestra la misma pantalla de Visitas (con "Volver") y se elimina la copia reducida `fk_visitas.blade.php`.

### Task 4: Inicio, menú CRM, login, ejercicio y páginas de error/legales

**Files:** Modify `layouts/inicio`, `layouts/crm`, `auth/login`, `auth/select_bd`, `errors/error_*` (4), `errors/pagina_inexistente`, `layouts/aviso_legal`, `layouts/politica_cookies`. (`auth/recuperar_pass` no: se elimina en la fase 1.)
Test: `/inicio`, `/crm`, `/login` (sin sesión), `/aviso_legal`, `/politica_cookies` al data provider; `select_bd` con 2 ejercicios en sesión.

- [x] **Step 1:** Data provider → FAIL. **Step 2:** conversión + ajustes (tarjeta de login, selector de ejercicio; las páginas de error usan la misma tarjeta). **Step 3:** Tests → PASS.
- [ ] **Step 4:** Chromium (hecho: login escritorio/móvil, login fallido, elegir ejercicio, inicio, CRM, 404, aviso legal) + validación del usuario. Commit + push.
- Nota: `errors/error_sesion` y `errors/error_conexion_gsBase` no se usan en ninguna parte. El aviso legal y la política de cookies tienen textos heredados de otra web (pendiente de revisión por el usuario).

### Task 5: Ayuda y Mapa Web

> Al hacerla: Ayuda y Mapa web piden la fuente Lato a Google Fonts y las capturas a `aycloud.selfip.net`; dejarlas en local como el resto. Del resaltador de sintaxis (`public/js/syntax-highlighter`) solo se usan `shCore` y 3 brushes.
>
> **Decisión del usuario (2026-12-15):** esta tarea se deja para el final, después de la Task 6. Hasta entonces Ayuda y Mapa web siguen en BS3, así que el `marco`/`menu` BS3 y `public/css/bootstrap.min.css` + `public/js/bootstrap.min.js` no se borran en la Task 6: se borran al cerrar esta.

**Files:** Modify `layouts/ayuda.blade.php` (444 líneas, prettyPhoto, Font Awesome 4.3, layout propio), `layouts/mapa_web.blade.php` (111). Test: `/ayuda`, `/mapa_web` al data provider.

- [ ] **Step 1:** Data provider → FAIL. **Step 2:** cambiar BS3 → BS5 en sus `<head>` propios, Font Awesome → Bootstrap Icons, comprobar prettyPhoto (si falla con BS5, sustituir por el modal de BS5). **Step 3:** Tests → PASS. **Step 4:** Chromium + validación. Commit + push.

### Task 6: Cierre — un solo layout, JS compartido en BS5, Bootstrap en local

> **Ajuste (2026-12-15):** se hace antes que la Task 5. Todo salvo lo que aún usan Ayuda y Mapa web (layout/menú BS3 y los ficheros de Bootstrap 3), que se borra al terminar la Task 5.

**Files:**
- Modify: `public/js/scripts.js`, `public/js/functions.js`, `public/js/datagrids.js` (atributos `data-bs-*`, `btn-close`, Bootstrap Icons, `.modal('show')`, lógica `collapse` con `show`)
- Modify: `public/css/custom.css` (selectores de navbar/pestañas/`.close` de BS3 → BS5)
- Rename: `layouts/marco_bs5` → `layouts/marco`; parciales `bs5/*` → sitio original. Delete: BS3 `marco`, `menu`, `crm_menu`, `formulario_busqueda`, `errors`, `errors-and-messages`.
- Create: `public/vendor/bootstrap-5.3.3/` y `public/vendor/bootstrap-icons-1.11.3/` (sin CDN). Delete: `public/css/bootstrap.min.css`, `public/js/bootstrap.min.js` (BS3) y el puente de Glyphicons de `bs5-compat`.
- Test: `Bootstrap5VistasTest` — todas las rutas; `assertDontSee('cdn.jsdelivr.net')`.

- [x] **Step 1:** Test sin CDN y sin `bs5-compat` → FAIL.
- [x] **Step 2:** Corregir el JS compartido y `custom.css`; renombrar layouts; Bootstrap en local; borrar BS3 y el puente. (También: Inter en local en vez de Google Fonts; `/recupera_pass` a BS5 con Altcha en lugar de la suma «2 + 7»; borradas `fk_fclientes`, `error_sesion` y `error_conexion_gsBase`, sin uso. Ayuda y Mapa web no usan el layout: cargan su propio `css/bootstrap.css` + `js/bootstrap.min.js`, que se quedan hasta la Task 5.)
- [x] **Step 3:** Tests → PASS; suite completa → PASS.
- [x] **Step 4:** Chromium en todas las pantallas (Review Focus 1–5, incluido imprimir/PDF/Excel): sin peticiones a terceros, sin 404 ni errores JS; tooltips, pestañas, modales, alertas, búsqueda, orden de columnas y listado OK. Excel falla por un fallo previo (abajo). Al desplegar: `php artisan view:clear`.
- [ ] **Step 5:** Validación del usuario de todo el CRM. Merge a `main` + push.

## Pendiente en gsBase (lado del usuario)

- Nombre del destinatario de las visitas de leads: `VI_NOMC` (de `a_select|ws-web` sobre `visitas`; se rellena al leer o al grabar con `a_update`/`a_insert|ws-web` → `a_graba_visita`) trae el nombre del cliente con el mismo código aunque `VI_TIPC = 'F'`. Debe salir de `fclientes.FC_DENO`. Laravel lo esquiva leyendo la ficha del lead; corregido en gsBase, la columna de nombre de la búsqueda de visitas podrá usar `VI_NOMC`.
- Subida de documentos de Futuros Clientes: decidir cómo se genera el ID en `dfclientes` (el primero se grabó con id `0`); `a_insert` responde "Visita guardada" también para documentos; falta enviar `DU_NM`.

## Fallos previos encontrados (no se arreglan sin aprobación)

- ~~Toda descarga de fichero da 500~~ (arreglado 2026-12-15, commit 6df0a93): `app/Http/Middleware/cacheControl.php` llama a `$response->header()`, que no existe en `BinaryFileResponse` (desde el primer commit). Afecta a Exportar Excel (`/exportar_excel_paso_2`), la plantilla xlsx de Futuros Clientes y `/ver_documento`. Arreglo: `$response->headers->set(...)`.
- ~~`Auth::routes()` deja públicas~~ (quitadas 2026-12-15, commit 8cda4ec) `/register` (crea usuarios en MySQL) y `/password/reset` (laravel/ui), que este CRM no usa (el acceso es contra gsBase).
- Recuperar contraseña: el correo enlaza a `/new-password/{token}`, ruta que no existe; además pide a la gestora de Amplya (`ConexGsbaseAmplya`) y el asunto dice «ay_crm». **Rehecho (2026-12-16)** con el flujo que decidió el usuario: `a_recupera_email|ws-web` → correo con enlace `/nueva-password/{token}` (60 min, un solo uso) → `a_cambia_password|ws-web`.

- El datepicker no se inicializa en Visitas: `public/js/calendarios.js` busca `.calendario input` y la clase está en el propio `<input>` (también en BS3).
- Error de consola `progressElem is not defined` al cargar Visitas (también en BS3).
- Los botones de búsqueda de "Acción Comercial" en Visitas se salen de su columna (también en BS3).
