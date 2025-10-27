<?php 

include ("conexion.php");
$con = conexion();

$sql = "SELECT * FROM administrador";
$query = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div id="caja">
        <form action="validar.php" method="POST">
            <h1>Iniciar Sesion</h1>
            <input type="text" name="email" placeholder="Correo Electronico">
            <input type="password" name="contraseña" placeholder="Contraseña">

            <input type="submit" value="Entrar">
        </form>
    </div>
</body>
</html>