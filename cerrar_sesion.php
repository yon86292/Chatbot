<?php
session_start();

$mensaje = "";
$cerrado = false;

if (isset($_SESSION['admin'])) {
  session_destroy();
  $mensaje = "Cerrando sesión... serás redirigido en unos segundos.";
  $cerrado = true;
  header("Refresh: 3; url=iniciar_sesion.html");
} else {
  $mensaje = "No se pudo cerrar sesión porque no estás conectado.";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Cerrando Sesión</title>
  <link rel="stylesheet" href="cerrar_sesion.css">
</head>
<body>
  <div class="mensaje <?php echo $cerrado ? 'exito' : 'error'; ?>">
    <h2><?php echo $mensaje; ?></h2>
    <?php if (!$cerrado): ?>
      <a href="iniciar_sesion.html">← Ir al inicio de sesión</a>
    <?php endif; ?>
  </div>
</body>
</html>
