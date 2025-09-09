<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Actualización</title>
  <link rel="stylesheet" href="anadir.css">
</head>
<body>
<?php
if (isset($_SESSION['admin'])) {
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_pregunta']) && isset($_POST['pregunta']) && isset($_POST['respuestas'])) {
        $id = $_POST['id_pregunta'];
        $pregunta = $_POST['pregunta'];
        $respuesta = $_POST['respuestas'];

        $usuario = "root";
        $servidor = "localhost";
        $base_datos = "chatp1";
        $contra2 = "";

        $conexion = mysqli_connect($servidor, $usuario, $contra2, $base_datos);

        echo '<div class="mensaje">';
        if ($conexion) {
            $consulta = "UPDATE respuestas SET pregunta = '$pregunta', respuesta = '$respuesta' WHERE id_pregunta = $id";
            $resultado = mysqli_query($conexion, $consulta);

            if ($resultado) {
                echo "<p class='exito'>Registro actualizado con éxito.<br>Serás redirigido en unos segundos...</p>";
                header("refresh:3;url=base_datos.php");
            } else {
                echo "<p class='error'>Error en la actualización.</p>";
            }
        } else {
            echo "<p class='error'>Error de conexión a la base de datos.</p>";
        }
        echo '</div>';
    } else {
        echo '<div class="mensaje"><p class="error">Faltan datos del formulario.</p></div>';
        header("refresh:3;url=base_datos.php");
    }
} else {
    echo '<div class="mensaje"><p class="error">Inicie sesión para acceder.</p></div>';
}
?>
</body>
</html>
