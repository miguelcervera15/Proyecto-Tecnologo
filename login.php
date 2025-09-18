<?php
session_start();

// Credenciales de usuario
$usuario = 'casadeifiori';
$clave = 'lunanegra2025';

// Verificar si se envió el formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuarioIngresado = $_POST['usuario'];
    $claveIngresada = $_POST['clave'];

    // Registro de depuración
    error_log("Usuario ingresado: $usuarioIngresado, Clave ingresada: $claveIngresada");

    // Validar credenciales
    if ($usuarioIngresado === $usuario && $claveIngresada === $clave) {
        $_SESSION['usuario'] = $usuario;
        header('Location: gestionar_productos.php'); // Redirigir a gestionar productos
        exit();
    } else {
        $error = 'Usuario o contraseña incorrectos.';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Casa Dei Fiori</title>
    <link rel="stylesheet" href="css/styles_login.css">

</head>
<body>
    <div class="login-container">
        <h2>Iniciar Sesión</h2>
        <?php if (isset($error)) { echo "<p style='color:red;'>$error</p>"; } ?>
        <form method="POST" action="">
            <input type="text" name="usuario" placeholder="Usuario" required>
            <input type="password" name="clave" placeholder="Contraseña" required>
            <button type="submit">Iniciar Sesión</button>
        </form>
    </div>
</body>
</html>
