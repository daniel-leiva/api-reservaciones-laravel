# API de Reservaciones (Laravel)

API REST académica desarrollada con Laravel 9 para la gestión de aerolíneas, vuelos, hoteles, disponibilidad de habitaciones y reservaciones de vuelos y hospedaje sobre MySQL.

## Características principales

- **Gestión de aerolíneas y vuelos:** consulta de aerolíneas (`GET /api/ver_aerolineas`), registro de aerolíneas (`POST /api/crear_aerolinea`), búsqueda de vuelos por fecha de salida, ciudad de origen y ciudad de destino (`GET /api/ver_vuelos/{fecha_salida}/{ciudad_salida}/{ciudad_destino}`), creación con generación automática de código `CV` (`POST /api/crear_vuelo`), actualización parcial (`PUT /api/modificar_vuelo`) y eliminación (`DELETE /api/eliminar_vuelo`).
- **Reservaciones de vuelos:** registro de reservas de solo ida o ida y retorno con selección de clase (`Turista` o `Primera Clase`) y conteo de adultos y niños (`POST /api/reservar_vuelo`), además del listado general de reservas (`GET /api/ver_reservas_vuelo`).
- **Gestión de hoteles y habitaciones:** listado de hoteles (`GET /api/ver_hoteles`), creación de hoteles con registro anidado de habitaciones e imágenes por URL (`POST /api/crear_hotel`), listado de habitaciones por hotel (`GET /api/habitaciones/{hotel}`) y filtrado paginado de habitaciones por hotel (`POST /api/filtrar_habitaciones/{hotel}`).
- **Reservaciones de habitaciones:** registro de reservas con fechas de *check-in* y *check-out*, cantidad de huéspedes y total (`POST /api/reservar_habitacion`), junto con la consulta de reservas por hotel (`GET /api/reservas_hotel/{hotel}`).
- **Esquema relacional en MySQL:** siete migraciones personalizadas para `aerolineas`, `vuelos`, `reserva_vuelos`, `hotels`, `habitacions`, `imagen_hotels` y `reserva_habitacions` con llaves foráneas.

## Tecnologías utilizadas

- **Backend:** PHP (`^8.0.2`), Laravel (`^9.19`), Laravel Sanctum (`^3.0`)
- **Frontend parcial:** Blade (`plantilla.blade.php`), Bootstrap 5 (`5.2.1`), Bootstrap Icons (`1.9.1`), Vue.js 3 (CDN), Vite (`^3.0.0`), Axios
- **Base de datos:** MySQL (migraciones Eloquent)

## Contexto y estado del proyecto

Proyecto académico enfocado en la capa backend de servicios REST para reservaciones de vuelos y hoteles. No está preparado para uso en producción.

Relación y diferencias frente a proyectos relacionados del mismo portafolio:
- **Relación con `sistema-reservaciones-laravel-vue`:** comparte el dominio de reservaciones de vuelos y hoteles en Laravel 9, pero `api-reservaciones-laravel` constituye una versión orientada únicamente a endpoints base de catálogo y reservas, sin los módulos de usuarios, métodos de pago, transacciones ni vistas completas del sistema web.
- **Diferencias respecto a `sistema-aerolinea-laravel-vue`:** `api-reservaciones-laravel` no incluye las vistas funcionales de reservación (`/inicio`, `/lista_vuelos` y `/vuelos_reservados` están declaradas en `routes/web.php` sin archivos `.blade.php` asociados, conservando únicamente `plantilla.blade.php` y `welcome.blade.php`) ni las tablas de huéspedes o transacciones con datos de pago.

Limitaciones comprobadas en el código actual:
- Los endpoints `/api/...` están definidos en `routes/web.php` sin middleware de autenticación ni autorización, y `VerifyCsrfToken` excluye todas las rutas (`*`).
- Los controladores asignan parámetros de entrada directamente sin reglas formales de validación (`$request->validate(...)`).
- No incluye seeders con datos iniciales ni pruebas automatizadas personalizadas para los endpoints de reservaciones.

## Autor y colaboradores

- **Daniel Alejandro Arita Leiva** — Desarrollo del proyecto (único contribuyente registrado en el historial Git).
