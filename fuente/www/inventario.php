<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.html");
    exit;
}

require_once "conexion.php";

$idUsuario = (int) $_SESSION["id_usuario"];

// Consultar únicamente el inventario del usuario
$sql = "SELECT p.id_producto, p.nombre, p.codigo,
               i.cantidad, i.stock_minimo
        FROM productos p
        INNER JOIN inventario i
            ON p.id_producto = i.id_producto
        WHERE p.id_usuario = ?
        AND p.estado = 'activo'
        ORDER BY p.nombre";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $idUsuario);
$stmt->execute();
$resultado = $stmt->get_result();

// Consultar productos activos del usuario
$sqlProductos = "SELECT id_producto, nombre, codigo
                 FROM productos
                 WHERE id_usuario = ?
                 AND estado = 'activo'
                 ORDER BY nombre";

$stmtProductos = $conexion->prepare($sqlProductos);
$stmtProductos->bind_param("i", $idUsuario);
$stmtProductos->execute();
$productos = $stmtProductos->get_result();
$mensajeInventario = $_SESSION["mensaje_inventario"] ?? null;
unset($_SESSION["mensaje_inventario"]);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ORVIX - Inventario</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="contenedor">

    <header>
        <img src="img/logo.png" alt="Logo ORVIX" class="logo">
    </header>

    <main>

        <h2>Gestión de Inventario</h2>

        <p>Controla las existencias de los productos disponibles en el negocio.</p>

<?php if ($mensajeInventario): ?>
    <div style="
        padding: 14px 18px;
        margin: 18px 0;
        border-radius: 12px;
        font-weight: 600;
        border: 1px solid <?= $mensajeInventario["tipo"] === "exito" ? "#b9e7c9" : "#f3c1c1" ?>;
        color: <?= $mensajeInventario["tipo"] === "exito" ? "#176b3a" : "#9f2525" ?>;
        background-color: <?= $mensajeInventario["tipo"] === "exito" ? "#e8f7ee" : "#fdecec" ?>;
    ">
        <?= htmlspecialchars($mensajeInventario["texto"]) ?>
    </div>
<?php endif; ?>


        <h3>Actualizar inventario</h3>

        <form action="actualizar_inventario.php" method="POST">

            <label for="id_producto">Producto</label>
            <select id="id_producto" name="id_producto" required>
                <option value="">Seleccione un producto</option>

                <?php if ($productos): ?>
                    <?php while ($producto = $productos->fetch_assoc()): ?>
                        <option value="<?= (int)$producto['id_producto'] ?>">
                            <?= htmlspecialchars($producto['nombre']) ?>
                            - <?= htmlspecialchars($producto['codigo']) ?>
                        </option>
                    <?php endwhile; ?>
                <?php endif; ?>
            </select>

            <label for="cantidad">Existencias actuales</label>
            <input type="number" id="cantidad" name="cantidad"
                   min="0" required>

            <label for="stock_minimo">Stock mínimo</label>
            <input type="number" id="stock_minimo" name="stock_minimo"
                   min="0" required>

            <button type="submit">Actualizar inventario</button>

        </form>

        <h3>Estado del inventario</h3>

        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Código</th>
                    <th>Existencias</th>
                    <th>Stock mínimo</th>
                    <th>Estado</th>
                </tr>
            </thead>

            <tbody>
                <?php if ($resultado && $resultado->num_rows > 0): ?>

                    <?php while ($producto = $resultado->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($producto['nombre']) ?></td>
                            <td><?= htmlspecialchars($producto['codigo']) ?></td>
                            <td><?= (int)$producto['cantidad'] ?></td>
                            <td><?= (int)$producto['stock_minimo'] ?></td>
                            <td>
                                <?php if ($producto['cantidad'] <= $producto['stock_minimo']): ?>
                                    Stock bajo
                                <?php else: ?>
                                    Disponible
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="5">No hay productos registrados en el inventario.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <br>
        <a class="volver" href="dashboard.php">Volver al Panel Principal</a>

    </main>
</div>

</body>
</html>

<?php
$stmt->close();
$stmtProductos->close();
$conexion->close();
?>
