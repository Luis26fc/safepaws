# SafePaws — Sistema Web de Adopción y Refugio de Mascotas

Proyecto para la asignatura Diseño Web (UFT). Aplicación PHP + MySQL con arquitectura Cliente/Servidor y sesiones para control de acceso de administradores.

## 1. Requisitos
- XAMPP / AppServ / WAMP (Apache + PHP 7.4+ + MySQL/MariaDB)
- Cualquier navegador moderno

## 2. Instalación local
1. Copia toda la carpeta `safepaws/` dentro de `htdocs` (XAMPP) o `www` (AppServ).
2. Abre **phpMyAdmin** y ejecuta el script `safepaws.sql` completo (crea la base de datos, las 4 tablas y los datos de prueba).
3. Revisa `funciones/conexion.php` y ajusta usuario/clave de tu MySQL si es distinto al de por defecto (`root` / sin clave).
4. Enciende Apache y MySQL desde el panel de XAMPP.
5. Abre en el navegador: `http://localhost/safepaws/paginas/index.php`

## 3. Acceso
- **Usuario:** `admin`
- **Clave:** `admin123`

## 4. Estructura del proyecto
```
/safepaws
  /imagenes/mascotas   -> fotos subidas por el formulario de inclusión
  /funciones           -> conexion.php, validaciones.php, sesion_check.php,
                           navbar.php y todos los procesadores (procesar_*.php)
  /css                 -> estilos.css
  /paginas              -> index.php (login), menu.php y los módulos:
                           registro_mascotas.php    (Inclusión mascota)
                           registro_adoptante.php   (Inclusión adoptante)
                           consulta_mascotas.php    (Consulta / filtro)
                           modificar_mascota.php    (Modificación)
                           reporte_adopciones.php   (Reporte por fechas)
                           logout.php
  safepaws.sql          -> modelo relacional completo
```

## 5. Modelo relacional
- **administradores** — usuarios que inician sesión (clave con `password_hash`).
- **mascotas** — catálogo de animales del refugio.
- **adoptantes** — solicitantes/familias adoptantes.
- **adopciones** — tabla intermedia (FK a `mascotas` y `adoptantes`) que registra cada adopción concretada con su fecha; es la que alimenta el módulo de Reporte.

## 6. Módulos implementados (mapa contra la rúbrica)
| Módulo | Archivo(s) |
|---|---|
| Inclusión | `registro_mascotas.php` + `registro_adoptante.php` |
| Modificación | `modificar_mascota.php` (cambia estado; si pasa a "Adoptada" crea el registro en `adopciones`) |
| Eliminación | `consulta_mascotas.php` (botón Eliminar) → `procesar_eliminacion.php` |
| Consulta | `consulta_mascotas.php` (filtro por especie y nombre) |
| Reporte | `reporte_adopciones.php` (rango de fechas) |
| Validaciones | `funciones/validaciones.php` (usadas en todos los `procesar_*.php`) + `required`/`type` en HTML |

## 7. Notas
- La conexión usa `mysqli` (la extensión `mysql_*` fue eliminada en PHP 7). Si tu profesor exige explícitamente `mysql_*`, solo funcionará en PHP 5.x, algo que ya no ofrecen los hostings gratuitos actuales — por eso se migró a `mysqli`, tal como lo permite el enunciado ("se prevé la oportunidad de emplear versiones más nuevas").
- Todas las páginas de `/paginas` (excepto `index.php` y `logout.php`) están protegidas por sesión vía `funciones/sesion_check.php`.
