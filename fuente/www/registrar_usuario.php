<?php
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Acceso no válido.");
}

// Recibir los datos del formulario
$nombre = trim($_POST["nombre"] ?? "");
$apellido = trim($_POST["apellido"] ?? "");
$fechaNacimiento = $_POST["fechaNacimiento"] ?? "";
$telefono = trim($_POST["telefono"] ?? "");
$direccion = trim($_POST["direccion"] ?? "");
$correo = trim($_POST["correo"] ?? "");
$contrasena = $_POST["contrasena"] ?? "";
$confirmar = $_POST["confirmarContrasena"] ?? "";

// Validar campos obligatorios
if (
    $nombre === "" ||
    $apellido === "" ||
    $fechaNacimiento === "" ||
    $telefono === "" ||
    $direccion === "" ||
    $correo === "" ||
    $contrasena === "" ||
    $confirmar === ""
) {
    exit("Todos los campos son obligatorios.");
}

// Validar correo
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    exit("El correo electrónico no es válido.");
}

// Validar contraseña
if (strlen($contrasena) < 8) {
    exit("La contraseña debe tener al menos 8 caracteres.");
}

if ($contrasena !== $confirmar) {
    exit("Las contraseñas no coinciden.");
}

// Validar fecha
$fecha = DateTime::createFromFormat("Y-m-d", $fechaNacimiento);

if (!$fecha || $fecha->format("Y-m-d") !== $fechaNacimiento) {
    exit("La fecha de nacimiento no es válida.");
}

// Crear nombre completo y proteger contraseña
$nombreCompleto = $nombre . " " . $apellido;
$contrasena_segura = password_hash($contrasena, PASSWORD_DEFAULT);

// Verificar si el correo ya existe
$sqlVerificar = "SELECT id_usuario FROM usuarios WHERE correo = ?";
$stmtVerificar = $conexion->prepare($sqlVerificar);
$stmtVerificar->bind_param("s", $correo);
$stmtVerificar->execute();

$resultado = $stmtVerificar->get_result();

if ($resultado->num_rows > 0) {
    $stmtVerificar->close();
    $conexion->close();
    exit("Este correo ya está registrado.");
}

$stmtVerificar->close();

// Registrar usuario
$sql = "INSERT INTO usuarios
        (nombre, correo, contrasena, rol, telefono, direccion, fecha_nacimiento)
        VALUES (?, ?, ?, 'empleado', ?, ?, ?)";

$stmt = $conexion->prepare($sql);

$stmt->bind_param(
    "ssssss",
    $nombreCompleto,
    $correo,
    $contrasena_segura,
    $telefono,
    $direccion,
    $fechaNacimiento
);

if ($stmt->execute()) {
    echo "¡Registro exitoso! Ya puedes iniciar sesión.";
    echo '<br><a href="login.html">Ir al inicio de sesión</a>';
} else {
    echo "No se pudo completar el registro. Inténtalo nuevamente.";
}

$stmt->close();
$conexion->close();
?>
