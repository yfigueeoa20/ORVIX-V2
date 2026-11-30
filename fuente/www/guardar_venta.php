<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.html");
    exit;
}

require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ventas.php");
    exit;
}

$id_usuario = (int)$_SESSION["id_usuario"];

$id_cliente = (int)($_POST["id_cliente"] ?? 0);
$id_producto = (int)($_POST["id_producto"] ?? 0);
$cantidad = $_POST["cantidad"] ?? "";
$metodo_pago = trim($_POST["metodo_pago"] ?? "");

if (
    !$id_cliente ||
    !$id_producto ||
    $cantidad === "" ||
    !ctype_digit((string)$cantidad) ||
    (int)$cantidad <= 0 ||
    !in_array($metodo_pago, ["Efectivo", "Transferencia", "Tarjeta"], true)
) {
    $_SESSION["mensaje_venta"] = [
        "tipo" => "error",
        "texto" => "Verifica los datos ingresados."
    ];

    header("Location: ventas.php");
    exit;
}

$cantidad = (int)$cantidad;

try {

    $conexion->begin_transaction();

    // Verificar que el cliente esté activo y pertenezca al usuario
    $sql = "SELECT id_cliente
            FROM clientes
            WHERE id_cliente = ?
            AND id_usuario = ?
            AND estado = 'activo'";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ii", $id_cliente, $id_usuario);
    $stmt->execute();

    if (!$stmt->get_result()->fetch_assoc()) {
        throw new Exception("El cliente no existe, está inactivo o no pertenece a tu negocio.");
    }

    $stmt->close();

    // Consultar producto e inventario
    $sql = "SELECT p.precio, i.cantidad
            FROM productos p
            INNER JOIN inventario i
                ON p.id_producto = i.id_producto
            WHERE p.id_producto = ?
            AND p.id_usuario = ?
            AND p.estado = 'activo'
            FOR UPDATE";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ii", $id_producto, $id_usuario);
    $stmt->execute();

    $producto = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$producto) {
        throw new Exception("El producto no existe o no pertenece a tu negocio.");
    }

    if ((int)$producto["cantidad"] < $cantidad) {
        throw new Exception("No hay suficientes unidades disponibles.");
    }

    $precio = (float)$producto["precio"];
    $total = $precio * $cantidad;

    // Registrar venta
    $sql = "INSERT INTO ventas
            (id_cliente, id_usuario, total, metodo_pago, estado)
            VALUES (?, ?, ?, ?, 'completada')";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param(
        "iids",
        $id_cliente,
        $id_usuario,
        $total,
        $metodo_pago
    );
    $stmt->execute();

    $id_venta = $conexion->insert_id;
    $stmt->close();

    // Registrar detalle de venta
    $sql = "INSERT INTO detalle_venta
            (id_venta, id_producto, cantidad, precio_unitario, subtotal)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param(
        "iiidd",
        $id_venta,
        $id_producto,
        $cantidad,
        $precio,
        $total
    );
    $stmt->execute();
    $stmt->close();

    // Descontar inventario
    $sql = "UPDATE inventario
            SET cantidad = cantidad - ?,
                fecha_actualizacion = CURRENT_TIMESTAMP
            WHERE id_producto = ?
            AND cantidad >= ?";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("iii", $cantidad, $id_producto, $cantidad);
    $stmt->execute();

    if ($stmt->affected_rows !== 1) {
        throw new Exception("No fue posible actualizar el inventario.");
    }

    $stmt->close();

    $conexion->commit();

    $_SESSION["mensaje_venta"] = [
        "tipo" => "exito",
        "texto" => "¡Venta registrada correctamente! Total: $" .
                   number_format($total, 0, ",", ".")
    ];

} catch (Throwable $e) {

    $conexion->rollback();

    $_SESSION["mensaje_venta"] = [
        "tipo" => "error",
        "texto" => $e->getMessage()
    ];
}

$conexion->close();

header("Location: ventas.php");
exit;
?>
