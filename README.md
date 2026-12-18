# GymControl - Sistema de Gestión de Gimnasio

Aplicación académica en PHP 8+ y MySQL con arquitectura MVC y operaciones CRUD para Miembros, Entrenadores y Sesiones.

## Requisitos
- PHP 8.1 o superior.
- MySQL 8 o compatible.
- Extensión PDO MySQL habilitada.
- Apache con `mod_rewrite` (XAMPP/MAMP) o servidor integrado de PHP.

## Base de datos
Importa `database/gimnasio.sql` desde phpMyAdmin o MySQL Workbench.

## Configuración
Edita `app/config/Database.php` y configura host, base de datos, usuario y contraseña según tu instalación.

## Ejecutar en Mac (servidor integrado PHP)
Desde la carpeta raíz del proyecto:
```bash
php -S localhost:8000 -t public public/router.php
```
Abre http://localhost:8000

El servidor integrado de PHP sirve los archivos estáticos desde `public` y permite usar las rutas amigables con este proyecto. Si utilizas Apache/MAMP, configura el DocumentRoot del sitio hacia la carpeta `public` y habilita `mod_rewrite` y `.htaccess`.

## Módulos
- Miembros: crear, listar, editar y eliminar.
- Entrenadores: crear, listar, editar y eliminar.
- Sesiones: crear, listar, editar y eliminar; cada sesión se relaciona con un miembro y un entrenador.

## Seguridad básica incluida
- Consultas preparadas con PDO.
- Escape de salida HTML.
- Token CSRF en formularios que modifican datos.
- Eliminación de miembros/entrenadores bloqueada cuando tienen sesiones relacionadas.

## Estructura MVC
- `app/models`: consultas y operaciones de datos.
- `app/controllers`: lógica de cada módulo.
- `app/views`: interfaz.
- `app/config`: conexión a la base de datos.
- `public`: punto de entrada y recursos públicos.
