<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.html");
    exit;
}

require_once "conexion.php";

$idUsuario = (int) $_SESSION["id_usuario"];

// Recuperar mensaje
$mensajeProducto = $_SESSION["mensaje_producto"] ?? null;
unset($_SESSION["mensaje_producto"]);

// Consultar únicamente productos activos del usuario
$sql = "SELECT p.id_producto, p.nombre, p.codigo, p.precio,
               COALESCE(i.cantidad, 0) AS stock
        FROM productos p
        LEFT JOIN inventario i
        ON p.id_producto = i.id_producto
        WHERE p.id_usuario = ?
        AND p.estado = 'activo'
        ORDER BY p.id_producto DESC";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $idUsuario);
$stmt->execute();

$resultado = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ORVIX - Productos</title>
    <link rel="stylesheet" href="styles.css">

    <style>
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

        .btn-eliminar {
            background: #c0392b;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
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

        <h2>Productos</h2>

        <p>
            Administra los productos disponibles y consulta
            la cantidad de existencias registradas.
        </p>

        <?php if ($mensajeProducto): ?>
            <div class="mensaje <?= $mensajeProducto["tipo"] === "exito" ? "mensaje-exito" : "mensaje-error" ?>">
                <?= htmlspecialchars($mensajeProducto["texto"]) ?>
            </div>
        <?php endif; ?>

        <h3>Productos registrados</h3>

        <table>

            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Código</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                <?php if ($resultado && $resultado->num_rows > 0): ?>

                    <?php while ($producto = $resultado->fetch_assoc()): ?>

                        <tr>
                            <td><?= htmlspecialchars($producto["nombre"]) ?></td>

                            <td><?= htmlspecialchars($producto["codigo"]) ?></td>

                            <td>
                                $<?= number_format((float)$producto["precio"], 0, ",", ".") ?>
                            </td>

                            <td><?= (int)$producto["stock"] ?></td>

                            <td>
                                <form action="eliminar_producto.php"
                                      method="POST"
                                      onsubmit="return confirm('¿Estás seguro de que deseas eliminar este producto? Se conservará su historial de ventas.');">

                                    <input type="hidden"
                                           name="id_producto"
                                           value="<?= (int)$producto["id_producto"] ?>">

                                    <button type="submit" class="btn-eliminar">
                                        Eliminar
                                    </button>

                                </form>
                            </td>
                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5">
                            Todavía no hay productos registrados.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

        <h3>Agregar producto</h3>

        <form action="guardar_producto.php" method="POST">

            <label for="producto">Nombre del producto</label>
            <input
                type="text"
                id="producto"
                name="nombre"
                placeholder="Ingrese el nombre"
                required
            >

            <label for="codigo">Código</label>
            <input
                type="text"
                id="codigo"
                name="codigo"
                placeholder="Ingrese el código"
                required
            >

            <label for="precio">Precio</label>
            <input
                type="number"
                id="precio"
                name="precio"
                min="0"
                step="0.01"
                placeholder="Ingrese el precio"
                required
            >

            <label for="stock">Cantidad de stock</label>
            <input
                type="number"
                id="stock"
                name="stock"
                min="0"
                step="1"
                placeholder="Ingrese la cantidad"
                required
            >

            <button type="submit">
                Agregar producto
            </button>

        </form>

        <a class="volver" href="dashboard.php">
            Volver al Panel Principal
        </a>

    </main>

</div>

</body>
</html>

<?php
$stmt->close();
$conexion->close();
?>
