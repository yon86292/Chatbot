<?php
if (isset($_POST['correo']) && isset($_POST['contrasena'])) {
$correo = $_POST['correo'];
$contra = $_POST['contrasena'];
if ($correo == "" && $contra == "") {
  echo "¡Debes completar todos los campos!";
} else {
$usuario = "root";
$servidor = "localhost";
$base_datos = "chatp1";
$contrabd = "";
$conexion = mysqli_connect($servidor, $usuario, $contrabd, $base_datos);
$mensaje = "";
$exito = false;
if ($conexion == true) {
  $consulta_admin = "SELECT * FROM admin WHERE correo = '$correo' AND contrasena = '$contra'";
  $respuesta_admin = mysqli_query($conexion, $consulta_admin);
  $consulta_user = "SELECT * FROM user WHERE correo = '$correo' AND contrasena = '$contra'";
  $respuesta_user = mysqli_query($conexion, $consulta_user);
  if ($respuesta_admin->num_rows == 1) {
    session_start();
    $_SESSION['admin'] = $correo;
    $mensaje = "¡Bienvenido Admin! Serás redirigido en unos segundos...";
    $exito = true;
    header("Refresh: 3; url=base_datos.php");
  } elseif ($respuesta_user->num_rows == 1) {
    session_start();
    $_SESSION['user'] = $correo;
    $mensaje = "¡Bienvenido Usuario! Serás redirigido en unos segundos...";
    $exito = true;
    header("Refresh: 3; url=chatbot.php");
  } else {
    $mensaje = "Usuario o contraseña incorrecta.";
  }
} else {
  $mensaje = "Error de conexión a la base de datos.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Mensaje</title>
  <link rel="stylesheet" href="consultar.css">
</head>
<body>
  <div class="mensaje <?php echo $exito ? 'exito' : 'error'; ?>">
    <h2><?php echo $mensaje; ?></h2>
    <?php if (!$exito): ?>
      <a href="iniciar_sesion.html">← Volver a intentar</a>
    <?php endif; ?>
  </div>
</body>
</html>
<?php
}
} else {
  echo "Acceso no válido. Por favor ingresa desde el formulario.";
}
?>