<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.html");
    exit;
}

require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: configuracion.php");
    exit;
}

$id_usuario = (int) $_SESSION["id_usuario"];

$nombre = trim($_POST["nombre"] ?? "");
$telefono = trim($_POST["telefono"] ?? "");
$correo = trim($_POST["correo"] ?? "");
$direccion = trim($_POST["direccion"] ?? "");

if ($nombre === "" || $correo === "") {
    $_SESSION["mensaje_configuracion"] = [
        "tipo" => "error",
        "texto" => "El nombre y el correo son obligatorios."
    ];

} elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    $_SESSION["mensaje_configuracion"] = [
        "tipo" => "error",
        "texto" => "El correo electrónico no es válido."
    ];

} else {
    try {
        $sql = "UPDATE usuarios
                SET nombre = ?, telefono = ?, correo = ?, direccion = ?
                WHERE id_usuario = ?";

        $stmt = $conexion->prepare($sql);

        $stmt->bind_param(
            "ssssi",
            $nombre,
            $telefono,
            $correo,
            $direccion,
            $id_usuario
        );

        $stmt->execute();

        if ($stmt->affected_rows >= 0) {
            $_SESSION["nombre"] = $nombre;

            $_SESSION["mensaje_configuracion"] = [
                "tipo" => "exito",
                "texto" => "¡Datos personales actualizados correctamente!"
            ];
        }

        $stmt->close();

    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() === 1062) {
            $_SESSION["mensaje_configuracion"] = [
                "tipo" => "error",
                "texto" => "Ese correo electrónico ya está registrado por otro usuario."
            ];
        } else {
            $_SESSION["mensaje_configuracion"] = [
                "tipo" => "error",
                "texto" => "No se pudieron actualizar los datos. Inténtalo nuevamente."
            ];
        }
    }
}

$conexion->close();

header("Location: configuracion.php");
exit;
?>
