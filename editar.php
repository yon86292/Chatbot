<?php
session_start();
if (isset($_SESSION['admin'])) {
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Editar Registro</title>
  <link rel="stylesheet" href="editar.css">
</head>
<body>
<a href="cerrar_sesion.php">Cerrar sesión</a>
<?php
  $usuario = "root";
  $servidor = "localhost";
  $base_datos = "chatp1";
  $contrabd = "";

  $conexion = mysqli_connect($servidor, $usuario, $contrabd, $base_datos);

  if ($conexion) {
    if (isset($_GET['id'])) {
      $id = $_GET['id'];
      $consulta = "SELECT * FROM respuestas WHERE id_pregunta = $id";
      $bases = mysqli_query($conexion, $consulta);
      foreach ($bases as $base) {
?>
  <div class="form-container">
    <form action="anadir.php" method="post">
      <input type="hidden" name="id_pregunta" value="<?php echo $base['id_pregunta']; ?>">
      <label for="pregunta">Pregunta</label>
      <input required type="text" name="pregunta" value="<?php echo $base['pregunta']; ?>">
      <label for="respuesta">Respuesta</label>
      <input required type="text" name="respuestas" value="<?php echo $base['respuesta']; ?>">
      <button type="submit">Enviar</button>
    </form>
  </div>
<?php
      }
    } else {
      echo "<p class='error'>ID no recibido.</p>";
      header("refresh:3; url=base_datos.php");
    }
  } else {
    echo "<p class='error'>Error de conexión.</p>";
  }
} else {
  echo "<p class='error'>Inicia sesión para acceder.</p>";
}
?>
</body>
</html>