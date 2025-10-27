<?php
include ("conexion.php");

$con = conexion();

$cedula = $_GET['cedula'];

$sql = "SELECT * FROM administrador WHERE cedula='$cedula'";
$query = mysqli_query($con, $sql);
$row = mysqli_fetch_array($query);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div>
        <form action="edit_user.php" method="POST">
            <h1>Editar Administrador</h1>

            <input type="text" name="p_nombre" placeholder="Primer Nombre" value=<?= $row['primer_nombre']?>>
            <input type="text" name="s_nombre" placeholder="Segundo Nombre" value=<?= $row['segundo_nombre']?>>
            <input type="text" name="p_apellido" placeholder="Primer Apellido" value=<?= $row['primer_apellido']?>>
            <input type="text" name="s_apellido" placeholder="Segundo Apellido" value=<?= $row['segundo_apellido']?>>
            <input type="hidden" name="cedula" value=<?= $row['cedula']?>>
            <input type="mail" name="mail" placeholder="Correo Electronico" value=<?= $row['mail']?>>
            <input type="text" name="clave" placeholder="Contraseña" value=<?= $row['password']?>>

            <input type="submit" value="Actualizar administrador">

        </form>
    </div>
    
</body>
</html>