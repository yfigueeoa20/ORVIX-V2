<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.html");
    exit;
}

require_once "conexion.php";

$idUsuario = (int) $_SESSION["id_usuario"];

// Recuperar mensaje
$mensajeCliente = $_SESSION["mensaje_cliente"] ?? null;
unset($_SESSION["mensaje_cliente"]);

// Consultar clientes activos del usuario
$sql = "SELECT id_cliente, nombre, documento, telefono, correo
        FROM clientes
        WHERE id_usuario = ?
        AND estado = 'activo'
        ORDER BY id_cliente DESC";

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
    <title>ORVIX - Clientes</title>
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
            <img src="img/logo.png" alt="Logo ORVIX" class="logo">
        </header>

        <main>

            <h2>Gestión de Clientes</h2>

            <p>
                Administra la información de los clientes
                registrados en ORVIX.
            </p>

            <?php if ($mensajeCliente): ?>
                <div class="mensaje <?= $mensajeCliente["tipo"] === "exito" ? "mensaje-exito" : "mensaje-error" ?>">
                    <?= htmlspecialchars($mensajeCliente["texto"]) ?>
                </div>
            <?php endif; ?>

            <h3>Registrar nuevo cliente</h3>

            <form action="guardar_cliente.php" method="POST">

                <label for="nombre">Nombre completo</label>
                <input type="text" id="nombre" name="nombre"
                       placeholder="Ingrese el nombre" required>

                <label for="documento">Número de documento</label>
                <input type="text" id="documento" name="documento"
                       placeholder="Ingrese el documento" required>

                <label for="telefono">Teléfono</label>
                <input type="tel" id="telefono" name="telefono"
                       placeholder="Ingrese el teléfono">

                <label for="correo">Correo electrónico</label>
                <input type="email" id="correo" name="correo"
                       placeholder="correo@ejemplo.com">

                <label for="direccion">Dirección</label>
                <input type="text" id="direccion" name="direccion"
                       placeholder="Ingrese la dirección">

                <button type="submit">Registrar cliente</button>

            </form>

            <h3>Clientes registrados</h3>

            <table>

                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Documento</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($resultado && $resultado->num_rows > 0): ?>

                        <?php while ($cliente = $resultado->fetch_assoc()): ?>

                            <tr>
                                <td><?= htmlspecialchars($cliente["nombre"]) ?></td>
                                <td><?= htmlspecialchars($cliente["documento"]) ?></td>
                                <td><?= htmlspecialchars($cliente["telefono"] ?? "") ?></td>
                                <td><?= htmlspecialchars($cliente["correo"] ?? "") ?></td>

                                <td>
                                    <form action="eliminar_cliente.php" method="POST"
                                          onsubmit="return confirm('¿Estás seguro de que deseas eliminar este cliente?');">

                                        <input type="hidden" name="id_cliente"
                                               value="<?= (int)$cliente["id_cliente"] ?>">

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
                                Todavía no hay clientes registrados.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

            <br>

            <a href="dashboard.php">Volver al panel principal</a>

        </main>

    </div>

</body>
</html>

<?php
$stmt->close();
$conexion->close();
?>
