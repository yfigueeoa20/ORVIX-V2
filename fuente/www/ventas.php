<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.html");
    exit;
}

require_once "conexion.php";

$id_usuario = (int) $_SESSION["id_usuario"];

// Recuperar notificación
$mensajeVenta = $_SESSION["mensaje_venta"] ?? null;
unset($_SESSION["mensaje_venta"]);

// Consultar clientes
$sqlClientes = "SELECT id_cliente, nombre
                FROM clientes
                WHERE id_usuario = ?
                AND estado = 'activo'
                ORDER BY nombre ASC";

$stmtClientes = $conexion->prepare($sqlClientes);
$stmtClientes->bind_param("i", $id_usuario);
$stmtClientes->execute();
$clientes = $stmtClientes->get_result();

// Consultar productos e inventario
$sqlProductos = "SELECT p.id_producto, p.nombre, p.codigo,
                        p.precio, i.cantidad
                 FROM productos p
                 INNER JOIN inventario i
                    ON p.id_producto = i.id_producto
                 WHERE p.id_usuario = ?
                 AND p.estado = 'activo'
                 ORDER BY p.nombre ASC";

$stmtProductos = $conexion->prepare($sqlProductos);
$stmtProductos->bind_param("i", $id_usuario);
$stmtProductos->execute();
$productos = $stmtProductos->get_result();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ORVIX - Ventas</title>

    <link rel="stylesheet" href="styles.css">

    <style>
        /* Notificaciones dentro de la página */
        .mensaje {
            padding: 14px 18px;
            margin: 18px 0;
            border-radius: 12px;
            font-weight: 600;
            border: 1px solid transparent;
        }

        .mensaje-exito {
            color: #176b3a;
            background: #e8f7ee;
            border-color: #b9e7c9;
        }

        .mensaje-error {
            color: #9f2525;
            background: #fdecec;
            border-color: #f3c1c1;
        }
    </style>
</head>

<body>

<div class="contenedor">

    <header>
        <img src="img/logo.png" alt="Logo ORVIX" class="logo">
        <h1>ORVIX</h1>
        <p>Gestión inteligente para tu negocio</p>
    </header>

    <main>

        <h2>Gestión de Ventas</h2>

        <p>Registra y administra las ventas realizadas en tu negocio.</p>

        <?php if ($mensajeVenta): ?>
            <div class="mensaje <?= $mensajeVenta["tipo"] === "exito" ? "mensaje-exito" : "mensaje-error" ?>">
                <?= htmlspecialchars($mensajeVenta["texto"]) ?>
            </div>
        <?php endif; ?>

        <h3>Registrar nueva venta</h3>

        <form action="guardar_venta.php" method="POST">

            <label for="id_cliente">Seleccionar cliente:</label>

            <select name="id_cliente" id="id_cliente" required>
                <option value="">Seleccione un cliente</option>

                <?php while ($cliente = $clientes->fetch_assoc()): ?>
                    <option value="<?= (int)$cliente["id_cliente"] ?>">
                        <?= htmlspecialchars($cliente["nombre"]) ?>
                    </option>
                <?php endwhile; ?>

            </select>

            <label for="id_producto">Seleccionar producto:</label>

            <select name="id_producto" id="id_producto" required>
                <option value="">Seleccione un producto</option>

                <?php while ($producto = $productos->fetch_assoc()): ?>
                    <option
                        value="<?= (int)$producto["id_producto"] ?>"
                        <?= (int)$producto["cantidad"] <= 0 ? "disabled" : "" ?>
                    >
                        <?= htmlspecialchars($producto["nombre"]) ?>
                        - Código: <?= htmlspecialchars($producto["codigo"]) ?>
                        - Precio: $<?= number_format((float)$producto["precio"], 0, ",", ".") ?>
                        - Stock: <?= (int)$producto["cantidad"] ?>
                    </option>
                <?php endwhile; ?>

            </select>

            <label for="cantidad">Cantidad:</label>

            <input
                type="number"
                name="cantidad"
                id="cantidad"
                min="1"
                required
                placeholder="Ingrese la cantidad"
            >

            <label for="metodo_pago">Método de pago:</label>

            <select name="metodo_pago" id="metodo_pago" required>
                <option value="">Seleccione un método de pago</option>
                <option value="Efectivo">Efectivo</option>
                <option value="Transferencia">Transferencia</option>
                <option value="Tarjeta">Tarjeta</option>
            </select>

            <button type="submit">Registrar venta</button>

        </form>

        <br>

        <a class="volver" href="dashboard.php">
            Volver al Panel Principal
        </a>

    </main>

</div>

</body>
</html>

<?php
$stmtClientes->close();
$stmtProductos->close();
$conexion->close();
?>
