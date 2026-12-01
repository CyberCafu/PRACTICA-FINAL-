# Sistema de solicitudes de soporte

Aplicación Laravel para registrar, consultar y gestionar solicitudes de soporte técnico de una institución educativa.

## Requisitos

- PHP 8.3 o superior y Composer
- Node.js y npm
- SQLite (configuración predeterminada) o una base de datos configurada en `.env`

## Instalación en Windows

Desde PowerShell, en la carpeta del proyecto:

```powershell
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate
if (-not (Test-Path database\database.sqlite)) { New-Item -ItemType File database\database.sqlite }
php artisan migrate --seed
npm.cmd install
npm.cmd run build
php artisan serve
```

Abre `http://127.0.0.1:8000`. Si ya existe un archivo `.env`, conserva su configuración y revisa que la conexión a la base de datos esté lista antes de migrar.

## Cuentas locales de demostración

El seeder crea estas cuentas únicamente en los entornos `local` y `testing`:

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | `admin@example.com` | `password` |
| Usuario | `test@example.com` | `password` |

Para cualquier despliegue real, cambia o elimina las credenciales de demostración y configura una cuenta administrativa segura.

## Funcionalidades

- Registro, inicio y cierre de sesión.
- CRUD de solicitudes propias con título, descripción, categoría y prioridad.
- Seguimiento del estado: pendiente, en proceso y resuelto.
- Panel administrativo con listado general, filtro por estado, datos del solicitante y actualización de estado.
- Validación de formularios y autorización para impedir que un usuario consulte, edite o elimine solicitudes ajenas.

## Pruebas

```powershell
php artisan test
```
