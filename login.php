<?php
session_start();
include("conexion.php");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST["usuario"];
    $password = hash("sha256", $_POST["password"]);

    $sql = "SELECT * FROM usuarios WHERE usuario = ? AND password = ?";
    $consulta = $conexion->prepare($sql);
    $consulta->bind_param("ss", $usuario, $password);
    $consulta->execute();

    $resultado = $consulta->get_result();

    if ($resultado->num_rows > 0) {
        $_SESSION["usuario"] = $usuario;
        header("Location: index.php");
        exit();
    } else {
        $mensaje = "Usuario o contraseña incorrectos";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login Anime</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="body-login">

    <div class="login-contenedor">
        <h1>Anime World</h1>
        <h2>Inicio de sesión</h2>

        <form method="POST">
            <input type="text" name="usuario" placeholder="Usuario" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <button type="submit">Ingresar</button>
        </form>

        <p class="error"><?php echo $mensaje; ?></p>
    </div>

</body>
</html>