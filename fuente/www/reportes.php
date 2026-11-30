<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.html");
    exit;
}

require_once "conexion.php";

$idUsuario = (int) $_SESSION["id_usuario"];

// Total de ventas y dinero vendido
$sqlVentas = "SELECT COUNT(*) AS total_ventas,
                     COALESCE(SUM(total), 0) AS dinero_vendido
              FROM ventas
              WHERE estado = 'completada'
              AND id_usuario = ?";

$stmtVentas = $conexion->prepare($sqlVentas);
$stmtVentas->bind_param("i", $idUsuario);
$stmtVentas->execute();
$ventas = $stmtVentas->get_result()->fetch_assoc();

// Ventas de hoy
$sqlHoy = "SELECT COALESCE(SUM(total), 0) AS total_hoy
           FROM ventas
           WHERE estado = 'completada'
           AND DATE(fecha_venta) = CURDATE()
           AND id_usuario = ?";

$stmtHoy = $conexion->prepare($sqlHoy);
$stmtHoy->bind_param("i", $idUsuario);
$stmtHoy->execute();
$hoy = $stmtHoy->get_result()->fetch_assoc();

// Total de productos del usuario
$sqlProductos = "SELECT COUNT(*) AS total
                 FROM productos
                 WHERE id_usuario = ?
                 AND estado = 'activo'";

$stmtProductos = $conexion->prepare($sqlProductos);
$stmtProductos->bind_param("i", $idUsuario);
$stmtProductos->execute();
$productos = $stmtProductos->get_result()->fetch_assoc();

// Total de clientes del usuario
$sqlClientes = "SELECT COUNT(*) AS total
                FROM clientes
                WHERE id_usuario = ?
                AND estado = 'activo'";

$stmtClientes = $conexion->prepare($sqlClientes);
$stmtClientes->bind_param("i", $idUsuario);
$stmtClientes->execute();
$clientes = $stmtClientes->get_result()->fetch_assoc();

// Productos con stock bajo del usuario
$sqlStock = "SELECT COUNT(*) AS total
             FROM inventario i
             INNER JOIN productos p
                ON i.id_producto = p.id_producto
             WHERE p.id_usuario = ?
             AND p.estado = 'activo'
             AND i.cantidad <= i.stock_minimo";

$stmtStock = $conexion->prepare($sqlStock);
$stmtStock->bind_param("i", $idUsuario);
$stmtStock->execute();
$stockBajo = $stmtStock->get_result()->fetch_assoc();

// Historial de ventas del usuario
$sqlHistorial = "SELECT v.id_venta, v.fecha_venta, v.total,
                        v.metodo_pago, c.nombre AS cliente
                 FROM ventas v
                 LEFT JOIN clientes c
                    ON v.id_cliente = c.id_cliente
                 WHERE v.id_usuario = ?
                 ORDER BY v.id_venta DESC";

$stmtHistorial = $conexion->prepare($sqlHistorial);
$stmtHistorial->bind_param("i", $idUsuario);
$stmtHistorial->execute();
$historial = $stmtHistorial->get_result();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ORVIX - Reportes</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>

<div class="contenedor">

    <header>
        <img src="img/logo.png" alt="Logo ORVIX" class="logo">
    </header>

    <main>

        <h2>Reportes</h2>

        <p>
            Consulta información resumida sobre las
            operaciones realizadas en el negocio.
        </p>

        <h3>Resumen general</h3>

        <table>
            <thead>
                <tr>
                    <th>Indicador</th>
                    <th>Resultado</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>Ventas de hoy</td>
                    <td>$<?= number_format($hoy["total_hoy"], 0, ",", ".") ?></td>
                </tr>

                <tr>
                    <td>Total de ventas</td>
                    <td><?= (int)$ventas["total_ventas"] ?></td>
                </tr>

                <tr>
                    <td>Dinero vendido</td>
                    <td>$<?= number_format($ventas["dinero_vendido"], 0, ",", ".") ?></td>
                </tr>

                <tr>
                    <td>Productos registrados</td>
                    <td><?= (int)$productos["total"] ?></td>
                </tr>

                <tr>
                    <td>Clientes registrados</td>
                    <td><?= (int)$clientes["total"] ?></td>
                </tr>

                <tr>
                    <td>Productos con stock bajo</td>
                    <td><?= (int)$stockBajo["total"] ?></td>
                </tr>
            </tbody>
        </table>

        <h3>Historial de ventas</h3>

        <table>
            <thead>
                <tr>
                    <th>Venta</th>
                    <th>Fecha</th>
                    <th>Cliente</th>
                    <th>Método de pago</th>
                    <th>Total</th>
                </tr>
            </thead>

            <tbody>
                <?php if ($historial && $historial->num_rows > 0): ?>

                    <?php while ($venta = $historial->fetch_assoc()): ?>
                        <tr>
                            <td>#<?= (int)$venta["id_venta"] ?></td>

                            <td>
                                <?= htmlspecialchars($venta["fecha_venta"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($venta["cliente"] ?? "Sin cliente") ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($venta["metodo_pago"]) ?>
                            </td>

                            <td>
                                $<?= number_format($venta["total"], 0, ",", ".") ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5">Todavía no hay ventas registradas.</td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>

        <br>

        <a class="volver" href="dashboard.php">
            Volver al Panel Principal
        </a>

    </main>

</div>

</body>
</html>

<?php
$stmtVentas->close();
$stmtHoy->close();
$stmtProductos->close();
$stmtClientes->close();
$stmtStock->close();
$stmtHistorial->close();

$conexion->close();
?>
