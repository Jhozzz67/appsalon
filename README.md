# AppSalon

Sistema web de citas para un salón de belleza.
Autor: Jose miguel rubiano escobar · Curso: Programacon Orientada a la Web

## Tecnologías
Laravel 13, Blade, Tailwind, MySQL, Sanctum, L5-Swagger, DomPDF, Maatwebsite Excel, Chart.js

## Instalación
```bash
git clone URL_DEL_REPOSITORIO
cd appsalon
composer install
npm install
cp .env.example .env
php artisan key:generate
```
Crea la base de datos `appsalon` en MySQL (XAMPP), configura `.env` y luego:
```bash
php artisan migrate --seed
npm run build
php artisan l5-swagger:generate
php artisan serve
```
Abre http://127.0.0.1:8000

## Usuarios de prueba
| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | admin@appsalon.com | admin123 |
| Cliente | cliente@appsalon.com | cliente123 |

## Funcionalidades
- Registro, login y roles (administrador, empleado, cliente)
- Servicios (CRUD) y reserva de citas con disponibilidad
- Correo de confirmación y reagendar cita
- Agenda, horarios y días bloqueados (administrador)
- Gestión de usuarios: roles y activar o desactivar
- Reportes en PDF, Excel y CSV, gráficas e ingresos
- API REST con Sanctum documentada en Swagger

## API
Documentación: http://127.0.0.1:8000/api/documentation
Para los endpoints protegidos, entra con `POST /api/auth/login` y pulsa **Authorize** con el token.

## Base de datos
El script SQL está en `database/appsalon.sql`.