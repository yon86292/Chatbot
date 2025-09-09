<?php
session_start();
if (isset($_SESSION['admin'])) {
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar Registro</title>
    <link rel="stylesheet" href="eliminar.css">
</head>
<body>
    <a href="cerrar_sesion.php">Cerrar sesión</a>
    <div class="mensaje">
        <?php
        if (isset($_GET['id']) && $_GET['id'] != "") {
            $id = $_GET['id'];
            $usuario = "root";
            $contrabd = "";
            $nombrebd = "chatp1";
            $servidor = "localhost";

            $conexion = mysqli_connect($servidor, $usuario, $contrabd, $nombrebd);
            if ($conexion) {
                $consulta = "DELETE FROM respuestas WHERE id_pregunta = $id";
                $eliminar = mysqli_query($conexion, $consulta);
                if ($eliminar) {
                    echo "<p class='exito'>Se eliminó correctamente.</p>";
                    header("refresh:3; url=base_datos.php");
                } else {
                    echo "<p class='error'>Error al eliminar el registro.</p>";
                }
            } else {
                echo "<p class='error'>Error de conexión a la base de datos.</p>";
            }
        } else {
            echo "<p class='error'>ID no válido.</p>";
            header("refresh:3; url=base_datos.php");
        }
        ?>
    </div>
</body>
</html>
<?php
} else {
    echo "<p class='error'>Inicia sesión para acceder.</p>";
}
?>
