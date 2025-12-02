<?php
// Activar errores para depuración
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Solo procesar si llegaron los datos
if(isset($_GET['nombre'], $_GET['email'], $_GET['mensaje'])) {
    $nombre = $_GET['nombre'];
    $email = $_GET['email'];
    $mensaje = $_GET['mensaje'];

    // Conexión a la base de datos
    $conn = new mysqli('localhost', 'root', '', 'resident_evil4_db');
    if($conn->connect_error) {
        die("Error de conexión: " . $conn->connect_error);
    }

    // Escapar datos
    $nombre = $conn->real_escape_string($nombre);
    $email = $conn->real_escape_string($email);
    $mensaje = $conn->real_escape_string($mensaje);

    // Insertar en tabla
    $sql = "INSERT INTO contactos (nombre,email,mensaje) VALUES ('$nombre','$email','$mensaje')";
    if(!$conn->query($sql)) {
        die("Error al guardar los datos: " . $conn->error);
    }

    $conn->close();
} else {
    die("Faltan datos en el formulario.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mensaje enviado</title>
    <!-- Cargar SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<script>
// Mostrar alerta de éxito
Swal.fire({
    icon: 'success',
    title: '¡Enviado!',
    text: 'Tu mensaje se guardó correctamente',
    confirmButtonText: 'Aceptar'
}).then(() => {
    // Redirigir al index
    window.location.href = 'index.php';
});
</script>
</body>
</html>
