<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.html");
    exit;
}

require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: inventario.php");
    exit;
}

$idUsuario = (int) $_SESSION["id_usuario"];

$id_producto = (int)($_POST["id_producto"] ?? 0);
$cantidad = $_POST["cantidad"] ?? "";
$stock_minimo = $_POST["stock_minimo"] ?? "";

if (
    $id_producto <= 0 ||
    $cantidad === "" ||
    $stock_minimo === "" ||
    !ctype_digit((string)$cantidad) ||
    !ctype_digit((string)$stock_minimo)
) {
    $_SESSION["mensaje_inventario"] = [
        "tipo" => "error",
        "texto" => "Verifica los datos ingresados. La cantidad y el stock mínimo deben ser números enteros."
    ];

    header("Location: inventario.php");
    exit;
}

$cantidad = (int)$cantidad;
$stock_minimo = (int)$stock_minimo;

$sql = "UPDATE inventario i
        INNER JOIN productos p
            ON i.id_producto = p.id_producto
        SET i.cantidad = ?,
            i.stock_minimo = ?,
            i.fecha_actualizacion = CURRENT_TIMESTAMP
        WHERE i.id_producto = ?
        AND p.id_usuario = ?
        AND p.estado = 'activo'";

$stmt = $conexion->prepare($sql);

$stmt->bind_param(
    "iiii",
    $cantidad,
    $stock_minimo,
    $id_producto,
    $idUsuario
);

if ($stmt->execute()) {

    if ($stmt->affected_rows > 0) {
        $_SESSION["mensaje_inventario"] = [
            "tipo" => "exito",
            "texto" => "¡Inventario actualizado correctamente!"
        ];
    } else {
        $_SESSION["mensaje_inventario"] = [
            "tipo" => "error",
            "texto" => "No se realizaron cambios o el producto no pertenece a tu negocio."
        ];
    }

} else {
    $_SESSION["mensaje_inventario"] = [
        "tipo" => "error",
        "texto" => "No se pudo actualizar el inventario."
    ];
}

$stmt->close();
$conexion->close();

header("Location: inventario.php");
exit;
?>
