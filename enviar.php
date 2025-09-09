<?php

  $pregunta = $_POST['pregunta'];

  if ($pregunta != "") {
    $usuario = "root";
    $servidor = "localhost";
    $base_datos = "chatp1";
    $contrasena = "";

    $conexion = mysqli_connect($servidor, $usuario, $contrasena, $base_datos);

    if ($conexion) {
      $consulta = "SELECT * FROM respuestas WHERE pregunta LIKE '%$pregunta%' LIMIT 1";
      $respuesta = mysqli_query($conexion, $consulta);

      if ($respuesta->num_rows > 0) {
        $fila = $respuesta->fetch_assoc();
        echo $fila['respuesta'];
      } else {
        echo "no existe";
      }
    } else {
      echo "error de conexion";
    }
  } else {
    echo "llena los campos";
  }

?>
