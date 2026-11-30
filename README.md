# ORVIX V2.0

### Sistema web de gestión empresarial

ORVIX es un sistema web diseñado para facilitar la administración y el control de las operaciones de pequeños negocios mediante diferentes módulos integrados.

## Objetivo del proyecto

Desarrollar una plataforma que permita gestionar información comercial, controlar inventarios, registrar ventas y consultar reportes desde un mismo sistema.

## Módulos del sistema

- **Inicio de sesión y registro:** acceso de usuarios.
- **Dashboard:** resumen general del negocio.
- **Productos:** registro y administración de productos.
- **Clientes:** gestión de información de clientes.
- **Ventas:** registro y consulta de ventas.
- **Inventario:** control de existencias y stock mínimo.
- **Reportes:** consulta de información y estadísticas.
- **Notificaciones:** avisos sobre el estado del sistema.
- **Configuración:** actualización de datos de la cuenta.

## Tecnologías utilizadas

- PHP
- HTML5
- CSS3
- JavaScript
- MariaDB
- MySQLi
- Git y GitHub
- Runix como entorno de servidor local
- phpMyAdmin para administrar la base de datos

## Base de datos

El sistema utiliza MariaDB y la base de datos `orvix_db`.

Entre sus tablas principales se encuentran:

- usuarios
- clientes
- productos
- inventario
- ventas
- detalle_venta

## Instalación y ejecución

1. Descargar o clonar el repositorio.
2. Configurar un servidor compatible con PHP y MariaDB.
3. Crear la base de datos `orvix_db`.
4. Importar la estructura y los datos de una copia SQL propia.
5. Copiar `conexion.ejemplo.php` como `conexion.php`.
6. Configurar las credenciales de conexión en `conexion.php`.
7. Iniciar el servidor y abrir el proyecto desde el navegador.

**Importante:** el archivo `conexion.php` y los respaldos de la base de datos no se incluyen en este repositorio por seguridad.

## Versión

ORVIX V2.0

Proyecto en desarrollo académico para el programa de Análisis y Desarrollo de Software (ADSO) del SENA.
