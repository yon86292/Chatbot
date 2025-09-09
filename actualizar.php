<?php
session_start();
if (isset($_SESSION['admin'])) {
?>
<a href="cerrar_sesion.php">cerrar_sesion</a>
<?php

$usuario = "root";
$servidor = "localhost";
$base_datos = "chatp1";
$contrasena = "";

$conexion = mysqli_connect($servidor, $usuario, $contrasena, $base_datos);

$id = $_POST['id_pregunta'];
$pregunta = $_POST['pregunta'];
$respuesta = $_POST['respuesta'];

if ($id != "" && $pregunta != "" && $respuesta != "") {
    if ($conexion == true) {
        $consulta = "UPDATE respuestas SET pregunta = '$pregunta', respuesta = '$respuesta' WHERE id_pregunta = $id";
        $resultado = mysqli_query($conexion, $consulta);

        if ($resultado == true) {
            echo "Actualización exitosa";
            header("Refresh: 2; URL=base_datos.php");
        } else {
            echo "Error al actualizar";
        }
    } else {
        echo "Error de conexión";
    }
} else {
    echo "Faltan datos del formulario.";
}
} else {
    echo "inicia sesion";
}
?>
