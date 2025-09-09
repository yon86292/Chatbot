<?php
session_start();
if (isset($_SESSION['admin'])) {
?>
<?php
$usuario = "root";
$servidor = "localhost";
$base_datos = "chatp1";
$contrabd = "";

$conexion = mysqli_connect($servidor, $usuario, $contrabd, $base_datos);
if (!$conexion) {
  echo "error";
}
$id = $_GET['id'];
$consulta = "SELECT * FROM respuestas WHERE id_pregunta = $id";
$bases = mysqli_query($conexion, $consulta);
foreach ($bases as $base) {
  ?>

<!DOCTYPE html>
<html lang="es" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title></title>
  </head>
  <body>
    <form action="recibir.php" method="post">
      <input type="hidden" name="id_pregunta" value="<?php echo $base['id_pregunta']; ?>">
      <label>Pregunta</label>
      <input required type="text" name="pregunta">
      <label>Respuesta</label>
      <input required type="text" name="respuesta">
      <button>Enviar</button>
    </form>
  </body>
</html>
<?php } ?>

<?php
}else {
  echo "inicia sesion";
  echo "<a href='iniciar_sesion.html'>eliminar</a>";
}
?>
