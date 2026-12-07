# ay_CRM · Gestión Comercial y Oportunidades

Aplicación Laravel derivada de **ay-obras-nuvol** que conserva únicamente el módulo
**CRM** del ERP ay_obras:

| Opción            | Ruta         | Ventana ERP |
|-------------------|--------------|-------------|
| Visitas           | `/visitas`   | `visitas`   |
| Futuros Clientes  | `/fclientes` | `fclientes` |

Más adelante se integrará con el proyecto de `tile.amply-whale.es`.

## Stack

- **Laravel 13** (actualizado desde Laravel 12 de ay-obras-nuvol) · PHP **≥ 8.3**
- Sin base de datos propia: los datos y el login van por socket contra **gsBase**
  (`app/Auth/*`, ventana `ws-web` con `a_select / a_insert / a_update / a_delete`),
  con la **misma conexión y el mismo acceso que ay-obras-nuvol** (empresa / email / contraseña
  y selección de ejercicio).
- Frontend sin compilación (jQuery + Bootstrap en `public/`), no hace falta Node.

## Qué se conserva además de las dos pantallas

Servicios comunes que usan Visitas y Futuros Clientes:

- Login, logout, recuperación de contraseña y selección/cambio de ejercicio.
- Búsquedas y lupas genéricas por AJAX (`/obtener_registro*`, `ajaxController`).
- Impresión PDF, exportación Excel/PDF, envío por e-mail y gestión de documentos.
- Inicio, página CRM, Mapa Web y Ayuda, reducidos a lo anterior.

## Módulos eliminados y cómo recuperarlos

Se quitaron Archivos, Compras, Ventas, Proyectos, Almacén, Tesorería, S.A.T. & Producción,
Utilidades y, dentro de CRM, **Llamadas** (controladores, requests, vistas y rutas).
También `public/webservice/` (endpoint heredado no usado por la aplicación).

Todo sigue en el historial de git. La etiqueta **`base-ay-obras-nuvol`** marca la copia
íntegra de ay-obras-nuvol de la que parte este proyecto (commit `26df8bf`):

```bash
# ver qué había
git show base-ay-obras-nuvol --stat
git ls-tree -r --name-only base-ay-obras-nuvol app/Http/Controllers

# recuperar un módulo (ejemplo: Llamadas)
git checkout base-ay-obras-nuvol -- \
    app/Http/Controllers/llamadasController.php \
    app/Http/Requests/llamadasRequest.php \
    resources/views/layouts/llamadas.blade.php
# ...y copiar sus rutas desde: git show base-ay-obras-nuvol:routes/web.php
```

> **ay-obras-nuvol no se modifica nunca desde este proyecto.** En el clon local, el remoto
> `upstream-obras` apunta a ese repo solo para *fetch*; su URL de *push* está desactivada.

## Puesta en marcha local

```bash
composer install
cp .env.example .env        # o reutilizar el .env de ay-obras-nuvol
php artisan key:generate
php artisan serve --host=127.0.0.1 --port=8001
```

Abrir http://127.0.0.1:8001 (el puerto 8000 queda libre para ay-obras-nuvol).

Pruebas: `vendor/bin/phpunit` (no necesitan gsBase).
