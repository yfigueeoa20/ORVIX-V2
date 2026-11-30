<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.html");
    exit;
}

require_once "conexion.php";
$idUsuario = (int) $_SESSION["id_usuario"];

// Consultar productos con stock bajo
$sqlStock = "SELECT p.nombre, p.codigo,
                    i.cantidad, i.stock_minimo
             FROM productos p
             INNER JOIN inventario i
             ON p.id_producto = i.id_producto
             WHERE p.id_usuario = ?
             AND p.estado = 'activo'
             AND i.cantidad <= i.stock_minimo
             ORDER BY i.cantidad ASC";

$stmtStock = $conexion->prepare($sqlStock);
$stmtStock->bind_param("i", $idUsuario);
$stmtStock->execute();
$alertas = $stmtStock->get_result();

// Consultar resumen de ventas del día
$sqlVentas = "SELECT COUNT(*) AS cantidad_ventas,
                     COALESCE(SUM(total), 0) AS total_vendido
              FROM ventas
              WHERE estado = 'completada'
              AND DATE(fecha_venta) = CURDATE()
              AND id_usuario = ?";

$stmtVentas = $conexion->prepare($sqlVentas);
$stmtVentas->bind_param("i", $idUsuario);
$stmtVentas->execute();
$resultadoVentas = $stmtVentas->get_result();

$ventas = $resultadoVentas->fetch_assoc();

$totalAlertas = $alertas ? $alertas->num_rows : 0;
$cantidadVentas = (int)$ventas["cantidad_ventas"];
$totalVendido = $ventas["total_vendido"];
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ORVIX - Notificaciones</title>
    <link rel="stylesheet" href="styles.css">

    <style>
        .notificacion {
            background: white;
            padding: 18px;
            margin: 15px 0;
            border-radius: 15px;
            border-left: 5px solid #6d4c8d;
        }

        .alerta {
            border-left-color: #e69b28;
        }

        .correcto {
            border-left-color: #329b64;
        }

        .notificacion h4 {
            margin-top: 0;
            color: #3b2a5a;
        }

        .estado {
            font-weight: bold;
        }

        .tabla-contenedor {
            overflow-x: auto;
        }

        .resumen {
            background: #f0ebf5;
            padding: 15px;
            border-radius: 12px;
            margin: 15px 0;
        }
    </style>
</head>

<body>

<div class="contenedor">

    <header>
        <h1>ORVIX</h1>
        <p>Gestión inteligente para tu negocio</p>
    </header>

    <main>

        <h2>Notificaciones</h2>

        <p>
            Consulta las alertas y avisos relacionados
            con las operaciones del negocio.
        </p>

        <h3>Alertas de inventario</h3>

        <?php if ($totalAlertas > 0): ?>

            <div class="notificacion alerta">
                <h4>⚠️ Atención: stock bajo</h4>
                <p>
                    Hay <?= $totalAlertas ?>
                    producto(s) que necesitan revisión.
                </p>
            </div>

            <div class="tabla-contenedor">
                <table>
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Código</th>
                            <th>Existencias</th>
                            <th>Stock mínimo</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php while ($producto = $alertas->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($producto["nombre"]) ?></td>
                                <td><?= htmlspecialchars($producto["codigo"]) ?></td>
                                <td><?= (int)$producto["cantidad"] ?></td>
                                <td><?= (int)$producto["stock_minimo"] ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

        <?php else: ?>

            <div class="notificacion correcto">
                <h4>✅ Inventario en buen estado</h4>
                <p>No hay productos con existencias iguales o inferiores al stock mínimo.</p>
            </div>

        <?php endif; ?>

        <h3>Avisos de ventas</h3>

        <div class="notificacion">
            <h4>🛍️ Resumen de ventas de hoy</h4>

            <p>
                Ventas completadas:
                <strong><?= $cantidadVentas ?></strong>
            </p>

            <p>
                Dinero vendido:
                <strong>
                    $<?= number_format($totalVendido, 0, ",", ".") ?>
                </strong>
            </p>
        </div>

        <h3>Estado del sistema</h3>

        <div class="notificacion correcto">
            <h4>✅ Sistema conectado</h4>
            <p>La información de las notificaciones se consulta desde la base de datos ORVIX.</p>
            <p class="estado">Estado: Activo</p>
        </div>

        <br>

        <a class="volver" href="dashboard.php">
            Volver al Panel Principal
        </a>

    </main>

</div>

</body>
</html>

<?php
$stmtStock->close();
$stmtVentas->close();
$conexion->close();
?>
