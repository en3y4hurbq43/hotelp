# Hotel Las Palmas — Sistema de gestión hotelera

Proyecto final: **Desarrollo e Implementación de una Solución Web Empresarial**
(Opción F — Sistema para Hotel).

**Stack:** Laravel 11 + Sanctum + MySQL · Vue 3 + Vite + Pinia + Vue Router
**Arquitectura:** Cliente–Servidor con MVC en el backend.

---

## Qué cubre este repositorio

| Paso | Requisito | Dónde está |
|---|---|---|
| 9 | Sistema funcional, login, CRUDs, validaciones, responsivo | `backend/` y `frontend/` |
| 10 | Git: ramas y 15+ commits descriptivos | `docs/PASO-10-GIT.md` |
| 11 | API REST (24 endpoints) | `backend/routes/api.php` · `docs/PASO-11-API-REST.md` |
| 12 | Codificación segura | `docs/PASO-12-SEGURIDAD.md` |
| 13 | Pruebas funcionales, integración y seguridad | `docs/PASO-13-PRUEBAS.md` |
| 14 | Despliegue con URL funcional | `docs/PASO-14-DESPLIEGUE.md` |
| 15–17 | Manuales, presentación y exposición | `docs/PASO-15-16-17-ENTREGABLES.md` |

**Los pasos 1 al 8 (análisis, DER, arquitectura, wireframes) van en tu documento
aparte** — este repositorio arranca en el Paso 9.

---

## Requisitos previos

PHP 8.2+, Composer, Node.js 18+, MySQL 8+.

---

## Instalación

### 1. Backend

```bash
# Crear el proyecto Laravel base
composer create-project laravel/laravel backend
cd backend

# Instalar Sanctum y publicar las rutas de API
composer require laravel/sanctum
php artisan install:api
```

Ahora **copia encima** los archivos de este repositorio:

```
backend/app/Models/                    (5 modelos)
backend/app/Http/Controllers/Api/      (7 controladores)
backend/app/Http/Middleware/RolMiddleware.php
backend/database/migrations/           (5 migraciones)
backend/database/seeders/DatabaseSeeder.php
backend/routes/api.php
backend/bootstrap/app.php
backend/config/cors.php
```

Configura y arranca:

```bash
cp .env.example .env
php artisan key:generate

# Crea la base primero:  CREATE DATABASE hotel_las_palmas;
php artisan migrate
php artisan db:seed

php artisan serve          # → http://localhost:8000
```

### 2. Frontend

```bash
cd ../frontend
npm install
cp .env.example .env
npm run dev                # → http://localhost:5173
```

---

## Cuentas de prueba

| Rol | Correo | Contraseña | Puede |
|---|---|---|---|
| Gerente | `gerente@laspalmas.com` | `gerente123` | Todo, incluidos usuarios y reportes |
| Recepcionista | `recepcion@laspalmas.com` | `recepcion123` | Reservaciones, huéspedes, consulta de habitaciones |

---

## Estructura

```
backend/
  app/Models/              Habitacion, Huesped, Reservacion, Pago, User
  app/Http/Controllers/Api/  Auth, Usuario, Huesped, Habitacion,
                             Reservacion, Pago, Reporte
  app/Http/Middleware/     RolMiddleware  (restricción por rol)
  database/migrations/     5 tablas con llaves primarias y foráneas
  routes/api.php           24 endpoints

frontend/
  src/views/               Login, Dashboard, Reservaciones, Huespedes,
                           Habitaciones, Usuarios, Reportes
  src/stores/auth.js       Sesión y rol con Pinia
  src/router/index.js      Guardián de rutas
  src/api/http.js          Cliente Axios con token
  src/assets/main.css      Estilos propios, responsivos
```

---

## Regla de negocio principal

Una habitación no puede tener dos reservaciones que se traslapen. Se valida en
`ReservacionController::verificarDisponibilidad()` con la regla:

```
existente.entrada < nueva.salida   Y   existente.salida > nueva.entrada
```

La validación vive **en el servidor**, no en Vue, porque el navegador se puede
manipular. Es el punto más importante que puedes mostrar en la exposición.
