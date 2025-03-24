# Gym System

Sistema de gestión para gimnasios desarrollado en PHP puro con arquitectura MVC ligera, enrutamiento manual, Eloquent ORM y una API REST para administración de clientes, usuarios, planes, rutinas, asistencias, pagos y dashboard.

## Descripción general

Este proyecto permite administrar un gimnasio de forma centralizada desde una interfaz web y una API. Está diseñado para manejar:

- Registro y control de clientes
- Gestión de entrenadores
- Administración de usuarios del sistema
- Control de planes y detalles de suscripciones
- Rutinas y asistencias
- Pagos y facturación PDF
- Dashboard con métricas resumidas
- Autenticación con JWT

## Tecnologías utilizadas

- PHP 8.2
- MySQL
- Eloquent ORM (Illuminate Database)
- FastRoute para enrutamiento
- Firebase JWT para autenticación
- Dompdf para exportación PDF
- Dotenv para variables de entorno
- HTML/CSS/JS para la parte web

## Estructura del proyecto

```text
gym-system/
├── app/
│   ├── Controllers/
│   │   ├── Api/
│   │   └── ...
│   ├── Middleware/
│   └── Models/
├── config/
│   ├── App/
│   ├── Database.php
│   ├── FastRoute.php
│   ├── PHPJWT.php
│   └── Pdf.php
├── core/
│   ├── Request.php
│   └── ViewHelpers.php
├── migrations/
│   ├── create_*.php
│   └── migrate.php
├── public/
│   ├── index.php
│   ├── files/
│   └── images/
├── routes/
│   ├── api.php
│   └── web.php
├── seeders/
│   ├── DatabaseSeeder.php
│   ├── seed.php
│   └── ...
├── views/
│   ├── admin/
│   ├── auth/
│   ├── layouts/
│   └── partials/
├── vendor/
├── .env
├── .env.example
├── composer.json
├── gym_system.sql
├── README.md
└── public/index.php
```

## Requisitos previos

Antes de iniciar el proyecto asegúrate de tener instalado:

- PHP 8.2
- Composer
- MySQL o MariaDB
- Servidor web local como Apache o Nginx
- WAMP, XAMPP o equivalente si trabajas en Windows

## Instalación

1. Clona el repositorio:

```bash
git clone https://github.com/ZielGit/gym-system.git
cd gym-system
```

2. Instala las dependencias:

```bash
composer install
```

3. Crea el archivo de entorno a partir del ejemplo:

```bash
cp .env.example .env
```

4. Configura tu base de datos en el archivo `.env`:

```env
APP_URL=http://localhost

DB_HOST=127.0.0.1
DB_DATABASE=gym_system
DB_USERNAME=root
DB_PASSWORD=

API_ADMIN_URL=http://localhost/api

JWT_SECRET=tu_clave_secreta
JWT_ALGORITHM=HS256
JWT_EXPIRATION_TIME=3600
```

## Generar clave JWT

Puedes generar un secret seguro con OpenSSL:

```bash
openssl rand -base64 32
```

O con PHP:

```php
<?php

echo base64_encode(random_bytes(32));
```

Luego coloca el valor generado en la variable `JWT_SECRET` dentro de `.env`.

### Ejecutar migraciones

```bash
php migrations/migrate.php
```

> Asegúrate de que la base de datos exista antes de ejecutar la migración.

### Ejecutar seeders

```bash
php seeders/seed.php
```

## Ejecutar el proyecto

### Iniciar servidor integrado de PHP

```bash
php -S localhost:8080 -t public
```

Luego abre la siguiente URL en el navegador:

```text
http://localhost:8080
```

Si estás usando Apache/XAMPP/WAMP, apunta el documento raíz al directorio `public` del proyecto.

## Autenticación

La API utiliza JWT para proteger rutas internas. El login se realiza en:

```http
POST /api/login
```

Ejemplo de payload esperado:

```json
{
  "email": "admin@example.com",
  "password": "password"
}
```

Si las credenciales son correctas, la API responde con un token de tipo Bearer.

## Credenciales por defecto

```text
usuario: admin@example.com
password: password
```

## Rutas principales

### Web

El enrutador web registra páginas como:

- `/` - Inicio
- `/auth/login` - Login
- `/admin/dashboard` - Dashboard administrativo
- `/admin/coaches` - Entrenadores
- `/admin/customers` - Clientes
- `/admin/customers/plan` - Planes de clientes
- `/admin/customers/payment` - Pagos de clientes
- `/admin/users` - Usuarios
- `/admin/plans` - Planes
- `/admin/routines` - Rutinas
- `/admin/attendances` - Asistencias
- `/admin/companies` - Empresas

### API

La API está agrupada bajo el prefijo `/api` y ofrece funcionalidades para:

#### Autenticación

- `POST /api/login`
- `GET /api/logout`

#### Clientes

- `GET /api/customers`
- `POST /api/customers`
- `GET /api/customers/{id}`
- `PUT /api/customers/{id}`
- `PUT /api/customers/status/{id}`
- `GET /api/customers/plan`
- `GET /api/customers/payments/{id}`
- `GET /api/customers/payment/{id}/pdf`

#### Entrenadores

- `GET /api/coaches`
- `POST /api/coaches`
- `GET /api/coaches/{id}`
- `PUT /api/coaches/{id}`
- `PUT /api/coaches/status/{id}`

#### Usuarios

- `GET /api/users`
- `POST /api/users`
- `GET /api/users/{id}`
- `POST /api/users/{id}`
- `PUT /api/users/status/{id}`
- `PUT /api/users/password/{id}`

#### Planes

- `GET /api/plans`
- `POST /api/plans`
- `GET /api/plans/{id}`
- `POST /api/plans/{id}`
- `PUT /api/plans/status/{id}`
- `GET /api/plans/customer`
- `POST /api/plans/customer`
- `GET /api/plans/customer/{id}`
- `PUT /api/plans/customer/details/{id}`

#### Rutinas

- `GET /api/routines`
- `POST /api/routines`
- `GET /api/routines/{id}`
- `PUT /api/routines/{id}`
- `PUT /api/routines/status/{id}`

#### Asistencias

- `GET /api/attendances`
- `POST /api/attendances`
- `GET /api/attendances/{id}`
- `PUT /api/attendances/{id}`
- `PUT /api/attendances/status/{id}`

#### Pagos

- `GET /api/payments`
- `POST /api/payments`
- `POST /api/payments/plan/{id}`

#### Dashboard

- `GET /api/dashboard`
- `GET /api/dashboard/products-sold/{id}`
- `GET /api/dashboard/sales/{id}`

#### Empresas

- `GET /api/companies/{id}`
- `POST /api/companies/{id}`

## Modelos principales

El proyecto define modelos para:

- `User`
- `Customer`
- `Coach`
- `Plan`
- `PlanDetails`
- `Routine`
- `Attendance`
- `Payment`
- `Company`

Estos modelos se usan junto con Eloquent para interactuar con MySQL y centralizar las consultas.

## Funcionalidades destacadas

- Panel de administración con dashboard de métricas
- Control de membresías y planes por cliente
- Registro de pagos con soporte a PDF
- Administración de entrenadores, clientes y usuarios
- Asistencia diaria de los clientes
- Sistema de autenticación basado en JWT
- Soporte para archivos e imágenes en `public/files` y `public/images`

## Consideraciones importantes

- El proyecto usa variables de entorno y requiere un `.env` válido.
- El archivo `public/index.php` carga la aplicación y la lógica de ruteo.
- El acceso a rutas API se configura con cabeceras CORS y JSON.
- La base de datos debe estar preparada antes de usar la API.
- Se recomienda usar una clave JWT real y robusta en producción.

## Licencia

Este proyecto está bajo la Licencia MIT. Ver el archivo [LICENSE](LICENSE.md) para más detalles.

## Autor

**Frans J. Vilcahuamán Rojas**
- GitHub: [@ZielGit](https://github.com/ZielGit)
- LinkedIn: [in/frans-vilcahuaman](https://www.linkedin.com/in/frans-vilcahuaman/)
