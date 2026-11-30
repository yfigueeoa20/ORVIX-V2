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

$nombre = trim($_POST["nombre"] ?? "");
$codigo = trim($_POST["codigo"] ?? "");
$precio = $_POST["precio"] ?? "";
$stock = $_POST["stock"] ?? "";

if ($nombre === "" || $codigo === "" || $precio === "" || $stock === "") {
    $_SESSION["mensaje_producto"] = [
        "tipo" => "error",
        "texto" => "Todos los campos son obligatorios."
    ];

    header("Location: productos.php");
    exit;
}

if (
    !is_numeric($precio) ||
    !is_numeric($stock) ||
    !is_finite((float)$precio) ||
    !is_finite((float)$stock) ||
    (float)$precio < 0 ||
    (float)$stock < 0 ||
    (float)$stock != (int)$stock
) {
    $_SESSION["mensaje_producto"] = [
        "tipo" => "error",
        "texto" => "El precio y el stock deben ser valores válidos. El stock debe ser un número entero."
    ];

    header("Location: productos.php");
    exit;
}

$precio = (float)$precio;
$stock = (int)$stock;

try {

    $conexion->begin_transaction();

    // Registrar producto asociado al usuario
    $sql = "INSERT INTO productos
            (nombre, codigo, precio, id_usuario)
            VALUES (?, ?, ?, ?)";

    $stmt = $conexion->prepare($sql);

    $stmt->bind_param(
        "ssdi",
        $nombre,
        $codigo,
        $precio,
        $idUsuario
    );

    $stmt->execute();

    $idProducto = $conexion->insert_id;
    $stmt->close();

    // Crear inventario inicial
    $sqlInventario = "INSERT INTO inventario
                      (id_producto, cantidad, stock_minimo)
                      VALUES (?, ?, 5)";

    $stmtInventario = $conexion->prepare($sqlInventario);

    $stmtInventario->bind_param(
        "ii",
        $idProducto,
        $stock
    );

    $stmtInventario->execute();
    $stmtInventario->close();

    $conexion->commit();

    $_SESSION["mensaje_producto"] = [
        "tipo" => "exito",
        "texto" => "Producto registrado correctamente."
    ];

} catch (Throwable $e) {

    $conexion->rollback();

    $_SESSION["mensaje_producto"] = [
        "tipo" => "error",
        "texto" => "No se pudo registrar el producto. Verifica que el código no esté repetido e inténtalo nuevamente."
    ];
}

$conexion->close();

header("Location: productos.php");
exit;
?>
