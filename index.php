<?php
session_start();
include("conexion.php");

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM series_anime";
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Series de Anime</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <header>
        <h1>Catálogo de Series de Animes 1234</h1>
        <p>Bienvenido: <?php echo $_SESSION["usuario"]; ?></p>
        <a href="logout.php" class="btn-salir">Cerrar sesión</a>
    </header>

    <main>
        <section class="contenedor">
            <h2>Lista de series registradas</h2>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Género</th>
                    <th>Temporadas</th>
                    <th>Estado</th>
                    <th>Calificación</th>
                </tr>

                <?php while ($fila = $resultado->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $fila["id"]; ?></td>
                    <td><?php echo $fila["nombre"]; ?></td>
                    <td><?php echo $fila["genero"]; ?></td>
                    <td><?php echo $fila["temporadas"]; ?></td>
                    <td><?php echo $fila["estado"]; ?></td>
                    <td><?php echo $fila["calificacion"]; ?></td>
                </tr>
                <?php } ?>
            </table>
        </section>
    </main>

</body>
</html>