# Fase 1 — Sesión y roles unificados — Plan de implementación

> **Para quien lo ejecute:** se hace en esta sesión, tarea a tarea, con TDD. Cada tarea termina con tests en verde,
> prueba en :8003 contra tilepeak, **validación del usuario** y commit. El push, cuando el usuario lo pida.

**Objetivo:** el rol del usuario sale de `cod_vendedor` (`a_valida_usuario`): `XX` = administrador, dos dígitos =
vendedor, cualquier otro valor no entra. Un vendedor solo ve y toca sus visitas y sus futuros clientes. La sesión se
cierra a los 10 minutos sin actividad, con contador en la barra superior.

**Arquitectura:** `GsbaseUserProvider` valida `cod_vendedor` y lo guarda en el usuario con `es_admin` / `es_vendedor`.
Un servicio `App\Services\AmbitoVendedor` da el filtro de gsBase y la comprobación de propiedad; lo usan
`visitasController`, `fclientesController` y `ajaxController` (búsquedas genéricas). Un middleware `CierreInactividad`
en el grupo web controla los 10 minutos; el layout pinta el contador.

**Plan general:** `docs/superpowers/plans/2026-12-09-fusion-b2b-crm.md` (fase 1).

## Decisiones (usuario, 2026-12-17)

- **D1:** `cod_vendedor` vacío o distinto de `XX` / dos dígitos → **no entra**. Aviso: «Tu usuario no tiene un
  vendedor asignado en la gestión. Habla con el administrador.»
- **D2:** `amplya_administrator` es un **usuario de gsBase** en tilepeak con `cod_vendedor = 'XX'`; Laravel no tiene
  ninguna puerta trasera. Ojo: `a_valida_usuario` rechaza la contraseña vacía («Debes introducir gestora, usuario y
  password.») y el login la exige, así que necesita una contraseña (aunque sea sencilla) hasta producción.
- **D3:** un vendedor solo ve **sus** visitas (`VI_VD`) y **sus** futuros clientes (`FC_VEN`); el administrador ve
  todo y puede filtrar por vendedor.
- La recuperación de contraseña **se queda** (rehecha el 2026-12-16): ya no es parte de esta fase.
- Vistas sin uso, `/register` y `/password/reset`: ya hechos en la Task 6 de la migración a BS5.

## Estado (2026-12-17, fin del día)

- **Task 1** hecha: commit `d9932ec`. **Task 2** hecha: commits `d1de8be` (visitas del vendedor) y `3a612bf`
  (fechas del listado de visitas como `dd\mm\aaaa`, `App\Services\FechaGsbase`). Las tres con push.
- **Task 3** hecha y con commit el 2026-12-18 **sin la validación completa del usuario** (no le da tiempo antes de la
  beta del lunes): lo que falta por probar está en la fase 9 del plan general. 150 tests en verde.
- **Task 4** hecha el 2026-12-18 (cierre a los 10 minutos sin actividad): 159 tests en verde y prueba en Chromium con
  `SESSION_INACTIVIDAD=40`. **Fase 1 terminada**; lo no probado, en la fase 9 del plan general.

## Restricciones

- Campos comprobados en tilepeak: `visitas.VI_VD` y `fclientes.FC_VEN` con el código de dos dígitos (`"01"`);
  `a_select` con `preguntas [['VI_VD', '=', '01']]` filtra bien. Un `a_select` de un solo registro devuelve un objeto,
  de varios un array.
- Textos visibles tuteando. Sin secretos en git. Repos congelados intactos.
- El filtro se aplica **en el servidor**; ocultar campos en la vista es solo comodidad.

## Review Focus

1. Un vendedor que escribe a mano `/obtener_registros/visitas/[]` o `/obtener_registro/fclientes/<id ajeno>` no ve nada ajeno.
2. Un vendedor que manda `VI_VD` / `FC_VEN` de otro en el alta o la modificación graba con el suyo.
3. Las peticiones AJAX renuevan la actividad en el servidor **y** el contador de la barra.
4. Al caducar en mitad de una petición AJAX, la pantalla va al login con el aviso, no se queda con un error mudo.
5. El administrador sigue viendo todo (registros sin vendedor incluidos, p. ej. la visita `00000`).

---

### Task 1: Rol en el login (D1, D2)

**Files:**
- Modify: `app/Auth/GsbaseUserProvider.php` (las dos ramas que leen `a_valida_usuario`)
- Modify: `tests/Support/fake_gsbase.php` (ya admite `cod_vendedor`)
- Test: `tests/Feature/LoginRolTest.php`

**Interfaces:**
- Produces: usuario con `cod_vendedor` (`'XX'` o `'\d\d'`), `es_admin: bool`, `es_vendedor: bool`.
- Produces: `GsbaseUserProvider::codVendedorValido(string $cod): bool` (static) — `XX` o dos dígitos, tras `strtoupper(trim())`.

- [x] Tests: `XX` entra con `es_admin=true, es_vendedor=false`; `07` entra con `es_vendedor=true`; `''`, `'7'`, `'ABC'`
  y sin la clave no entran, redirigen a `/login` con el aviso de D1 y `assertGuest()`.
- [x] Implementar: si el código no es válido, `session()->flash('error', aviso)` y `null` / `false`.
- [x] Revisar tests existentes que usan el gsBase falso sin `cod_vendedor` (pasarles `'01'`).
- [x] Vivo: test.amplya (`01`) entra. Commit.

### Task 2: Visitas, solo las del vendedor (D3)

**Files:**
- Create: `app/Services/AmbitoVendedor.php`
- Modify: `app/Http/Controllers/visitasController.php`, `app/Http/Controllers/ajaxController.php`,
  `resources/views/layouts/visitas.blade.php`
- Test: `tests/Feature/VisitasAmbitoTest.php`

**Interfaces:**
- `AmbitoVendedor::vendedor(): ?string` — `null` para el administrador, el código para un vendedor.
- `AmbitoVendedor::filtro(string $tabla): ?array` — `['VI_VD', '=', vd]` para `visitas`, `['FC_VEN', '=', vd]` para
  `fclientes`, `null` para el administrador o para otras tablas.
- `AmbitoVendedor::puedeVer(string $tabla, string $id): bool` — `a_select` del campo de vendedor del registro.
- `AmbitoVendedor::campoVendedor(string $tabla): ?string` — `VI_VD` / `FC_VEN`.

- [x] Tests (gsBase falso con `selects` filtrando por la pregunta de vendedor):
  - la búsqueda de visitas y el listado mandan `['VI_VD','=','07']` a gsBase para el vendedor, y no para `XX`;
  - `/obtener_registros…/visitas/…` y `/obtener_registro/visitas/<id>` de otro vendedor → sin registros;
  - alta y modificación de un vendedor graban `VI_VD = '07'` aunque el formulario mande otro;
  - modificar, borrar o descargar el iCal de una visita ajena → aviso «No puedes ver ni cambiar visitas de otro vendedor.» y nada en gsBase;
  - el administrador ve y graba con el `VI_VD` que elija.
- [x] Implementar en `ajaxController` (añadir el filtro a las preguntas de `obtenerTodosRegistros` / `obtenerRegistros`;
  `obtenerUnRegistro` devuelve vacío si no `puedeVer`) y en `visitasController` (consulta, listado, alta, modificación, borrado, iCal).
- [x] Vista: para el vendedor, el captador fijo (solo lectura) y sin filtro de vendedor en el listado.
- [x] Vivo con test.amplya (`01`): ve 00001–00003 y no la 00000. Commit.

### Task 3: Futuros Clientes, solo los del vendedor (D3)

**Files:**
- Modify: `app/Http/Controllers/fclientesController.php`, `resources/views/layouts/fclientes.blade.php`
- Test: `tests/Feature/FClientesAmbitoTest.php`

**Interfaces:**
- Consumes: `AmbitoVendedor` (Task 2).

- [ ] Tests: listado, lupa (`/clave_ajena/fclientes`, `fkFClientes`) y búsquedas genéricas filtran por `FC_VEN` para el
  vendedor; alta, modificación e importación XLSX graban `FC_VEN = '07'`; con un futuro cliente ajeno → aviso
  «No puedes ver ni cambiar futuros clientes de otro vendedor.» en modificar, borrar, documentación (ver, descargar,
  guardar, borrar), presupuestos y sus líneas, visitas del CRM, archivar visita y traspasar a cliente.
- [ ] Implementar con `AmbitoVendedor::puedeVer('fclientes', $id)` al principio de cada acción por id.
- [ ] Vista: para el vendedor, el campo vendedor fijo y sin filtro de vendedor en el listado.
- [x] Vivo con test.amplya: ve el lead 00000 (`FC_VEN 01`). Commit (validación completa en la fase 9 del plan general).

**Hecho (sin commit):** `fclientesController` (`AJENO`, `esAjeno`, `documentoAjeno`, `registroUnico`), `fclientesRequest`
(`FC_VEN` forzado), `AmbitoVendedor::porDefecto()` (también la usa `visitasController::captadorPorDefecto`), vista
(consultor fijo y filtro de listado fijo para el vendedor), `tests/Feature/FClientesAmbitoTest.php` (17 tests),
`FClientesGrabarTest` (lead del vendedor en el gsBase falso). Además, fuera del plan:
- `visitasController::buscarPresupuestosCliente` con tipo `F` y lead ajeno → 403.
- **Fallo previo arreglado:** con un solo registro gsBase devuelve un objeto y `$res[0]` era el código. Traspasar a
  cliente daba de alta un **cliente vacío**; el CIF repetido no se detectaba; archivar acción **sobrescribía `FC_TRES`**
  con solo la última; el listado con un resultado salía mal. Ahora `registroUnico()`.
- Archivar acción graba la visita con `VI_VD` (el del vendedor; si archiva el administrador, el `FC_VEN` del lead).
- Listado: `FC_FPA` con `FechaGsbase` (la pantalla del listado no tiene campos de fecha).
- La descarga de un documento exige que su `DU_FCLI` sea el lead de la URL (para todos).
- Decisión tomada sin consultar: en un lead propio, la pestaña de visitas del CRM enseña todas sus visitas, aunque alguna
  tenga otro `VI_VD` (historial completo del lead).

**Vivo en :8003 (solo lecturas, test.amplya `01`):** búsqueda, lupa y listado → solo 00000; documentación, descarga del
documento 0, presupuestos y visitas del 00000 OK; 00001 → 403 con el aviso. Sin probar en vivo: traspasar y archivar
(escriben en tilepeak). Pendiente: comprobar como `amplya_administrator` que el administrador lo ve todo.

### Task 4: Cierre a los 10 minutos sin actividad

**Files:**
- Create: `app/Http/Middleware/CierreInactividad.php`; Delete: `app/Http/Middleware/SesionTimeOut.php` (sin usar, 60 s)
- Modify: `bootstrap/app.php` (grupo web), `config/session.php` (`lifetime` ≥ 10), `resources/views/layouts/menu.blade.php`
  (contador), `public/js/scripts.js` (cuenta atrás, reinicio en `ajaxComplete`, 401 → login)
- Test: `tests/Feature/CierreInactividadTest.php`

**Interfaces:**
- `config('session.inactividad')` = 600 (segundos), `SESSION_INACTIVIDAD` en `.env.example`.

- [x] Tests: con sesión iniciada, una petición a los 599 s sigue dentro y renueva; a los 601 s → `/login` con
  «Tu sesión se ha cerrado tras 10 minutos sin actividad.» y `assertGuest()`; en AJAX (`X-Requested-With`) → 401 JSON
  con `redirect: /login`; las pantallas de invitado no se ven afectadas; el layout lleva el contador con `600`.
- [x] Implementar middleware (marca `ultima_actividad` en sesión; al caducar `Auth::logout()`, `invalidate()`, `regenerateToken()`).
- [x] Contador «Desconexión: 10:00» en la barra (como el B2B); a 0 envía el formulario de logout (POST).
- [x] Vivo en Chromium: el contador baja, una búsqueda lo reinicia. Commit.

**Hecho:** `CierreInactividad` en el grupo web (anota `ultima_actividad` también tras la petición del login), 401 JSON
con `redirect` también para AJAX sin sesión (`bootstrap/app.php`), logout con `motivo=inactividad` → aviso en el login,
contador «Desconexión: mm:ss» en `menu.blade.php` (rojo el último minuto; cuenta con la hora, no con los ticks),
`SesionTimeOut` borrado. Chromium (40 s): baja, una petición AJAX lo reinicia, a cero → login con el aviso; con el
cierre de la cuenta atrás desactivado, la petición AJAX tras caducar el servidor lleva al login. Sin errores JS.

### Cierre de la fase

- [x] Actualizar el plan general (fase 1 hecha, D1–D3 resueltas, recuperación de contraseña fuera de "quitar").
- [x] Batería completa, validación del usuario y push cuando lo pida.
