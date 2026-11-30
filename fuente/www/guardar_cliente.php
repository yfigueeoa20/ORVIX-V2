<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.html");
    exit;
}

require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: clientes.php");
    exit;
}

$idUsuario = (int) $_SESSION["id_usuario"];

$nombre = trim($_POST["nombre"] ?? "");
$documento = trim($_POST["documento"] ?? "");
$telefono = trim($_POST["telefono"] ?? "");
$correo = trim($_POST["correo"] ?? "");
$direccion = trim($_POST["direccion"] ?? "");

// Validar campos obligatorios
if ($nombre === "" || $documento === "") {

    $_SESSION["mensaje_cliente"] = [
        "tipo" => "error",
        "texto" => "El nombre y el documento son obligatorios."
    ];

    header("Location: clientes.php");
    exit;
}

try {

    $sql = "INSERT INTO clientes
            (nombre, documento, telefono, correo, direccion, id_usuario)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conexion->prepare($sql);

    $stmt->bind_param(
        "sssssi",
        $nombre,
        $documento,
        $telefono,
        $correo,
        $direccion,
        $idUsuario
    );

    if ($stmt->execute()) {

        $_SESSION["mensaje_cliente"] = [
            "tipo" => "exito",
            "texto" => "¡Cliente registrado correctamente!"
        ];

    } else {

        throw new Exception("No se pudo registrar el cliente.");
    }

    $stmt->close();

} catch (Throwable $e) {

    $_SESSION["mensaje_cliente"] = [
        "tipo" => "error",
        "texto" => "No se pudo registrar el cliente. Verifica los datos e inténtalo nuevamente."
    ];
}

$conexion->close();

header("Location: clientes.php");
exit;
?>
