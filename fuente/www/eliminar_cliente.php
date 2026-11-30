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
$idCliente = (int) ($_POST["id_cliente"] ?? 0);

if ($idCliente <= 0) {
    $_SESSION["mensaje_cliente"] = [
        "tipo" => "error",
        "texto" => "No se pudo identificar el cliente."
    ];

    header("Location: clientes.php");
    exit;
}

// Eliminación lógica: conserva los datos y el historial de ventas
$sql = "UPDATE clientes
        SET estado = 'inactivo'
        WHERE id_cliente = ?
        AND id_usuario = ?
        AND estado = 'activo'";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("ii", $idCliente, $idUsuario);

if ($stmt->execute() && $stmt->affected_rows === 1) {

    $_SESSION["mensaje_cliente"] = [
        "tipo" => "exito",
        "texto" => "El cliente fue eliminado correctamente. Su historial de ventas se conserva."
    ];

} else {

    $_SESSION["mensaje_cliente"] = [
        "tipo" => "error",
        "texto" => "No se pudo eliminar el cliente. Verifica que pertenezca a tu cuenta."
    ];
}

$stmt->close();
$conexion->close();

header("Location: clientes.php");
exit;
?>
