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

$contrasena_actual = $_POST["contrasena_actual"] ?? "";
$contrasena_nueva = $_POST["contrasena_nueva"] ?? "";
$confirmar_contrasena = $_POST["confirmar_contrasena"] ?? "";

if (
    $contrasena_actual === "" ||
    $contrasena_nueva === "" ||
    $confirmar_contrasena === ""
) {
    $_SESSION["mensaje_contrasena"] = [
        "tipo" => "error",
        "texto" => "Debes completar todos los campos."
    ];

} elseif (strlen($contrasena_nueva) < 8) {
    $_SESSION["mensaje_contrasena"] = [
        "tipo" => "error",
        "texto" => "La nueva contraseña debe tener mínimo 8 caracteres."
    ];

} elseif ($contrasena_nueva !== $confirmar_contrasena) {
    $_SESSION["mensaje_contrasena"] = [
        "tipo" => "error",
        "texto" => "Las nuevas contraseñas no coinciden."
    ];

} else {
    try {
        $sql = "SELECT contrasena
                FROM usuarios
                WHERE id_usuario = ?";

        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $id_usuario);
        $stmt->execute();

        $resultado = $stmt->get_result();

        if ($resultado->num_rows !== 1) {
            $_SESSION["mensaje_contrasena"] = [
                "tipo" => "error",
                "texto" => "No se encontró el usuario."
            ];
        } else {
            $usuario = $resultado->fetch_assoc();

            if (!password_verify($contrasena_actual, $usuario["contrasena"])) {
                $_SESSION["mensaje_contrasena"] = [
                    "tipo" => "error",
                    "texto" => "La contraseña actual es incorrecta."
                ];
            } else {
                $nuevo_hash = password_hash(
                    $contrasena_nueva,
                    PASSWORD_DEFAULT
                );

                $sqlActualizar = "UPDATE usuarios
                                  SET contrasena = ?
                                  WHERE id_usuario = ?";

                $stmtActualizar = $conexion->prepare($sqlActualizar);
                $stmtActualizar->bind_param(
                    "si",
                    $nuevo_hash,
                    $id_usuario
                );

                $stmtActualizar->execute();

                $_SESSION["mensaje_contrasena"] = [
                    "tipo" => "exito",
                    "texto" => "¡Contraseña actualizada correctamente!"
                ];

                $stmtActualizar->close();
            }
        }

        $stmt->close();

    } catch (mysqli_sql_exception $e) {
        $_SESSION["mensaje_contrasena"] = [
            "tipo" => "error",
            "texto" => "No se pudo actualizar la contraseña. Inténtalo nuevamente."
        ];
    }
}

$conexion->close();

header("Location: configuracion.php");
exit;
?>
