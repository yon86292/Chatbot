<?php
session_start();
if (isset($_SESSION['admin'])) {
$pregunta = $_POST['pregunta'];
$respuesta = $_POST['respuesta'];
$id = ['id_pregunta']
if ($pregunta != "" && $respuesta != "" && $id != "") {
$usuario = "root";
$servidor = "localhost";
$base_datos = "chatp1";
$contrasena = "";

$conexion = mysqli_connect($servidor, $usuario, $contrasena, $base_datos);
if ($conexion == true) {
    $consulta = "INSERT INTO respuestas(id_pregunta, pregunta, respuesta) VALUES ('$pregunta','$respuesta')";
    $chat = mysqli_query($conexion, $consulta);
    if ($chat == true) {
      echo "se agrego correctamente";
    }else {
      echo "error al agregar";
    }

}else {
  echo "inicia sesion";
  echo "<a href='iniciar_sesion.html'>eliminar</a>";
}
}else {
  echo "llena los campos";
}
?>
