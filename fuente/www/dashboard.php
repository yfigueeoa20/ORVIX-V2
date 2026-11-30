<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.html");
    exit;
}

require_once "conexion.php";
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$idUsuario = (int) $_SESSION["id_usuario"];
$nombreUsuario = $_SESSION["nombre"] ?? "Usuario";

// Ventas de hoy
$sqlVentas = "SELECT COALESCE(SUM(total), 0) AS total
              FROM ventas
              WHERE estado = 'completada'
              AND DATE(fecha_venta) = CURDATE()
              AND id_usuario = ?";

$stmt = $conexion->prepare($sqlVentas);
$stmt->bind_param("i", $idUsuario);
$stmt->execute();
$ventasHoy = $stmt->get_result()->fetch_assoc()["total"];
$stmt->close();

// Productos
$sqlProductos = "SELECT COUNT(*) AS total
                 FROM productos
                 WHERE id_usuario = ?
                 AND estado = 'activo'";

$stmt = $conexion->prepare($sqlProductos);
$stmt->bind_param("i", $idUsuario);
$stmt->execute();
$totalProductos = $stmt->get_result()->fetch_assoc()["total"];
$stmt->close();

// Stock bajo
$sqlStock = "SELECT COUNT(*) AS total
             FROM inventario i
             INNER JOIN productos p
             ON i.id_producto = p.id_producto
             WHERE i.cantidad <= i.stock_minimo
             AND p.id_usuario = ?
             AND p.estado = 'activo'";

$stmt = $conexion->prepare($sqlStock);
$stmt->bind_param("i", $idUsuario);
$stmt->execute();
$stockBajo = $stmt->get_result()->fetch_assoc()["total"];
$stmt->close();

// Clientes
$sqlClientes = "SELECT COUNT(*) AS total
                FROM clientes
                WHERE id_usuario = ?
                AND estado = 'activo'";

$stmt = $conexion->prepare($sqlClientes);
$stmt->bind_param("i", $idUsuario);
$stmt->execute();
$totalClientes = $stmt->get_result()->fetch_assoc()["total"];
$stmt->close();

$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ORVIX - Inicio</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0 0 90px 0;
            background: #f5f3f7;
            color: #29252f;
            font-family: Arial, sans-serif;
        }

        .contenedor {
            width: 100%;
            max-width: 700px;
            margin: auto;
        }

        header {
            background: #3b2a5a;
            padding: 20px;
            border-radius: 0 0 25px 25px;
            text-align: center;
        }

        .logo {
            width: 210px;
            max-width: 90%;
            height: auto;
        }

        main {
            padding: 20px;
        }

        .saludo h2 {
            color: #3b2a5a;
            margin-bottom: 5px;
        }

        .saludo p {
            margin-top: 0;
        }

        .buscador {
            background: white;
            padding: 14px;
            border-radius: 15px;
            margin: 20px 0;
        }

        .buscador input {
            width: 90%;
            border: none;
            outline: none;
            font-size: 15px;
        }

        .bienvenida {
            background: #6d4c8d;
            color: white;
            padding: 22px;
            border-radius: 20px;
        }

        .bienvenida h1 {
            margin-top: 0;
        }

        .seccion {
            margin-top: 25px;
        }

        .seccion h2 {
            color: #3b2a5a;
        }

        .tarjetas {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .tarjeta {
            background: white;
            padding: 18px;
            border-radius: 18px;
        }

        .icono {
            font-size: 25px;
        }

        .tarjeta p {
            margin: 8px 0;
        }

        .tarjeta strong {
            display: block;
            font-size: 20px;
            color: #3b2a5a;
        }

        .accesos {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .acceso {
            background: white;
            padding: 18px;
            border-radius: 18px;
            text-decoration: none;
            color: #29252f;
        }

        .acceso span {
            display: block;
            font-size: 28px;
            margin-bottom: 8px;
        }

        .acceso strong {
            display: block;
            color: #3b2a5a;
        }

        .acceso small {
            display: block;
            margin-top: 5px;
        }

        .menu {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 78px;
            background: white;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            overflow-x: auto;
            overflow-y: hidden;
            box-shadow: 0 -3px 12px #dddddd;
            z-index: 1000;
        }

        .menu a {
            flex: 0 0 70px;
            height: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-decoration: none;
            color: #6d4c8d;
            font-size: 11px;
            font-weight: bold;
            text-align: center;
            border-radius: 12px;
        }

        .menu a:hover {
            background: #f0ebf5;
        }

        .menu span {
            display: block;
            font-size: 22px;
            margin-bottom: 4px;
        }

        .cerrar {
            text-align: center;
            margin: 25px 0;
        }

        .cerrar a {
            background: #dc2626;
            color: white;
            padding: 12px 25px;
            border-radius: 10px;
            text-decoration: none;
            display: inline-block;
        }

        @media (max-width: 400px) {
            .tarjetas,
            .accesos {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="contenedor">

    <header>
        <img src="img/logo.png" alt="Logo ORVIX" class="logo">
    </header>

    <main>

        <section class="saludo">
            <h2>Hola, <?= htmlspecialchars($nombreUsuario) ?> 👋</h2>
            <p>Bienvenido a ORVIX</p>
        </section>

        <div class="buscador">
            🔍
            <input type="text" placeholder="Buscar en ORVIX">
        </div>

        <section class="bienvenida">
            <h1>Todo bajo control</h1>
            <p>Gestiona tu negocio desde un solo lugar.</p>
        </section>

        <section class="seccion">
            <h2>Resumen del negocio</h2>

            <div class="tarjetas">

                <div class="tarjeta">
                    <div class="icono">💰</div>
                    <p>Ventas de hoy</p>
                    <strong>
                        $<?= number_format($ventasHoy, 0, ",", ".") ?>
                    </strong>
                </div>

                <div class="tarjeta">
                    <div class="icono">📦</div>
                    <p>Productos</p>
                    <strong><?= $totalProductos ?></strong>
                </div>

                <div class="tarjeta">
                    <div class="icono">⚠️</div>
                    <p>Stock bajo</p>
                    <strong><?= $stockBajo ?></strong>
                </div>

                <div class="tarjeta">
                    <div class="icono">👥</div>
                    <p>Clientes</p>
                    <strong><?= $totalClientes ?></strong>
                </div>

            </div>
        </section>

        <section class="seccion">
            <h2>Accesos rápidos</h2>

            <div class="accesos">

                <a class="acceso" href="productos.php">
                    <span>📦</span>
                    <strong>Productos</strong>
                    <small>Gestionar productos</small>
                </a>

                <a class="acceso" href="clientes.php">
                    <span>👥</span>
                    <strong>Clientes</strong>
                    <small>Gestionar clientes</small>
                </a>

                <a class="acceso" href="inventario.php">
                    <span>📊</span>
                    <strong>Inventario</strong>
                    <small>Controlar existencias</small>
                </a>

                <a class="acceso" href="ventas.php">
                    <span>🛍️</span>
                    <strong>Ventas</strong>
                    <small>Registrar ventas</small>
                </a>

            </div>
        </section>

    </main>

    <nav class="menu">

        <a href="dashboard.php">
            <span>⌂</span>
            Inicio
        </a>

        <a href="clientes.php">
            <span>👥</span>
            Clientes
        </a>

        <a href="productos.php">
            <span>📦</span>
            Productos
        </a>

        <a href="inventario.php">
            <span>📊</span>
            Inventario
        </a>

        <a href="ventas.php">
            <span>🛍️</span>
            Ventas
        </a>

        <a href="reportes.php">
            <span>📈</span>
            Reportes
        </a>

        <a href="configuracion.php">
            <span>⚙️</span>
            Configuración
        </a>

        <a href="notificaciones.php">
            <span>🔔</span>
            Avisos
        </a>

    </nav>

    <div class="cerrar">
        <a href="cerrar_sesion.php">Cerrar sesión</a>
    </div>

</div>

</body>
</html>
