# Portal Breeze

Proyecto de la Guía de Laboratorio N.º 8 de INF560: autenticación con Laravel Breeze y personalización del starter kit.

## Descripción

Portal académico mínimo construido con Laravel Breeze Blade. Incluye autenticación, branding personalizado, interfaz en español, registro con rol y paneles protegidos para tres tipos de usuario:

- `admin`
- `docente`
- `estudiante`

## Requisitos

- PHP 8.3 o superior
- Composer 2.x
- Node.js 20 LTS o superior
- PostgreSQL 14 o superior

## Instalación

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
npm run build
php artisan serve
```

Configura la conexión PostgreSQL en `.env` antes de ejecutar las migraciones.

## Credenciales del Administrador

- Correo: `admin@uatf.edu.bo`
- Contraseña: `password`

El usuario administrador se crea desde `database/seeders/DatabaseSeeder.php`.

## Usuarios Demo Para Capturas

- Docente: `docente@uatf.edu.bo` / `password`
- Estudiante: `estudiante@uatf.edu.bo` / `password`

## Capturas Por Rol

### Panel de Administración

![Panel de Administración](docs/screenshots/panel-admin.png)

### Panel Docente

![Panel Docente](docs/screenshots/panel-docente.png)

### Panel Estudiante

![Panel Estudiante](docs/screenshots/panel-estudiante.png)

## Funcionalidades Implementadas

- Laravel Breeze instalado con pila Blade.
- Logo y colores de marca personalizados con Tailwind CSS.
- Interfaz de autenticación localizada al español.
- Campo `role` agregado al modelo `User` y al formulario de registro.
- Validación segura del rol con `Rule::in(User::SELF_ROLES)`.
- Usuario administrador creado únicamente desde seeder.
- Middleware `role` para proteger paneles por rol.
- Redirección posterior al login según el rol del usuario.
- Navbar condicionado por rol.

## Repositorio

Repositorio de entrega:

<https://github.com/LIMBERTH55/PORTAL-BREEZE.git>

Etiqueta de entrega:

`v1.0.0`
