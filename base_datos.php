<?php
session_start();
if (isset($_SESSION['admin'])) {
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Respuestas</title>
    <link rel="stylesheet" href="tabla.css">
</head>
<body>
    <div class="container">
        <nav class="menu">
            <a href="cerrar_sesion.php" class="btn">Cerrar sesión</a>
            <a href="paginacecytem.php" class="btn">Pagina Principal</a>
        </nav>
        <h1>Respuestas Registradas</h1>

        <?php
        $usuario = "root";
        $servidor = "localhost";
        $base_datos = "chatp1";
        $contra2 = "";

        $conexion = mysqli_connect($servidor, $usuario, $contra2, $base_datos);
        if ($conexion) {
            $consulta = "SELECT * FROM respuestas";
            $bases = mysqli_query($conexion, $consulta);

            echo "<div class='tabla-wrapper'>";
            echo "<table>";
            echo "<tr>
                    <th>ID</th>
                    <th>Pregunta</th>
                    <th>Respuesta</th>
                    <th>Modificar</th>
                    <th>Eliminar</th>
                  </tr>";

            foreach ($bases as $base) {
                echo "<tr>";
                echo "<td>" . $base['id_pregunta'] . "</td>";
                echo "<td>" . $base['pregunta'] . "</td>";
                echo "<td>" . $base['respuesta'] . "</td>";
                echo "<td><a href='editar.php?id=" . $base['id_pregunta'] . "' class='edit'>Modificar</a></td>";
                echo "<td><a href='eliminar.php?id=g" . $base['id_pregunta'] . "' class='delete'>Eliminar</a></td>";
                echo "</tr>";
            }

            echo "</table>";
            echo "</div>";
        } else {
            echo "<p class='error'>Error de conexión</p>";
        }
        ?>
    </div>
</body>
</html>
<?php
} else {
    echo "<p class='error'>Inicia sesión para acceder.</p>";
    header("refresh:3; url=iniciar_sesion.html");
}
?>
