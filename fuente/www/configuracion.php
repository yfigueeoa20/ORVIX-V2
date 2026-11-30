<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.html");
    exit;
}

require_once "conexion.php";

$id_usuario = (int) $_SESSION["id_usuario"];

$sql = "SELECT nombre, telefono, correo, direccion
        FROM usuarios
        WHERE id_usuario = ?";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();

$resultado = $stmt->get_result();
$usuario = $resultado->fetch_assoc();

$stmt->close();

if (!$usuario) {
    exit("No se encontró el usuario.");
}

// Recuperar mensajes de los formularios
$mensajeConfiguracion = $_SESSION["mensaje_configuracion"] ?? null;
$mensajeContrasena = $_SESSION["mensaje_contrasena"] ?? null;

unset($_SESSION["mensaje_configuracion"]);
unset($_SESSION["mensaje_contrasena"]);

function seguro($valor) {
    return htmlspecialchars($valor ?? "", ENT_QUOTES, "UTF-8");
}

$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ORVIX - Configuración</title>
    <link rel="stylesheet" href="styles.css">

    <style>
        body {
            margin: 0;
            padding: 20px;
            background: #f5f3ff;
            font-family: Arial, sans-serif;
        }

        .contenedor-config {
            max-width: 700px;
            margin: 25px auto;
        }

        .panel {
            background: white;
            padding: 25px;
            margin-bottom: 22px;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(0,0,0,.08);
        }

        h1, h2 {
            color: #4c1d95;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
            color: #333;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
        }

        button {
            margin-top: 20px;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            background: #6d28d9;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .volver {
            display: inline-block;
            margin-bottom: 20px;
            color: #6d28d9;
            text-decoration: none;
            font-weight: bold;
        }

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

<div class="contenedor-config">

    <a class="volver" href="dashboard.php">← Volver al inicio</a>

    <h1>Configuración de ORVIX</h1>
    <p>Administra tus datos personales y la seguridad de tu cuenta.</p>

    <section class="panel">
        <h2>Datos personales</h2>

        <?php if ($mensajeConfiguracion): ?>
            <div class="mensaje <?= $mensajeConfiguracion["tipo"] === "exito" ? "mensaje-exito" : "mensaje-error" ?>">
                <?= seguro($mensajeConfiguracion["texto"]) ?>
            </div>
        <?php endif; ?>

        <form action="guardar_configuracion.php" method="POST">

            <label>Nombre completo</label>
            <input type="text" name="nombre"
                   value="<?= seguro($usuario["nombre"]) ?>"
                   required>

            <label>Teléfono</label>
            <input type="tel" name="telefono"
                   value="<?= seguro($usuario["telefono"]) ?>">

            <label>Correo electrónico</label>
            <input type="email" name="correo"
                   value="<?= seguro($usuario["correo"]) ?>"
                   required>

            <label>Dirección</label>
            <input type="text" name="direccion"
                   value="<?= seguro($usuario["direccion"]) ?>">

            <button type="submit">Guardar cambios</button>
        </form>
    </section>

    <section class="panel">
        <h2>Cambiar contraseña</h2>

        <?php if ($mensajeContrasena): ?>
            <div class="mensaje <?= $mensajeContrasena["tipo"] === "exito" ? "mensaje-exito" : "mensaje-error" ?>">
                <?= seguro($mensajeContrasena["texto"]) ?>
            </div>
        <?php endif; ?>

        <form action="cambiar_contrasena.php" method="POST">

            <label>Contraseña actual</label>
            <input type="password" name="contrasena_actual"
                   autocomplete="current-password" required>

            <label>Nueva contraseña</label>
            <input type="password" name="contrasena_nueva"
                   minlength="8" autocomplete="new-password" required>

            <label>Confirmar nueva contraseña</label>
            <input type="password" name="confirmar_contrasena"
                   minlength="8" autocomplete="new-password" required>

            <button type="submit">Actualizar contraseña</button>
        </form>
    </section>

</div>

</body>
</html>
