<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.html");
    exit;
}

require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: productos.php");
    exit;
}

$idUsuario = (int) $_SESSION["id_usuario"];
$idProducto = (int) ($_POST["id_producto"] ?? 0);

if ($idProducto <= 0) {
    $_SESSION["mensaje_producto"] = [
        "tipo" => "error",
        "texto" => "No se pudo identificar el producto."
    ];

    header("Location: productos.php");
    exit;
}

$sql = "UPDATE productos
        SET estado = 'inactivo'
        WHERE id_producto = ?
        AND id_usuario = ?
        AND estado = 'activo'";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("ii", $idProducto, $idUsuario);

if ($stmt->execute() && $stmt->affected_rows === 1) {
    $_SESSION["mensaje_producto"] = [
        "tipo" => "exito",
        "texto" => "El producto fue eliminado correctamente. Su historial de ventas se conserva."
    ];
} else {
    $_SESSION["mensaje_producto"] = [
        "tipo" => "error",
        "texto" => "No se pudo eliminar el producto. Verifica que pertenezca a tu cuenta."
    ];
}

$stmt->close();
$conexion->close();

header("Location: productos.php");
exit;
?>
