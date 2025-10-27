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
    <title>Administradores CRUD</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>
    <div>
        <form action="insert_user.php" method="POST">
            <h1>Crear Administrador</h1>

            <input type="text" name="p_nombre" placeholder="Primer Nombre">
            <input type="text" name="s_nombre" placeholder="Segundo Nombre">
            <input type="text" name="p_apellido" placeholder="Primer Apellido">
            <input type="text" name="s_apellido" placeholder="Segundo Apellido">
            <input type="int" name="cedula" placeholder="Cedula">
            <input type="mail" name="mail" placeholder="Correo Electronico">
            <input type="text" name="clave" placeholder="Contraseña">

            <input type="submit" value="Agregar Administrador">

        </form>
    </div>

    <div>
        <h2>Admistradores Registrados</h2>
        <table>
            <thead>
                <tr>
                    <th>Primer Nombre</th>
                    <th>Segundo Nombre</th>
                    <th>Primer Apellido</th>
                    <th>Segundo Apellido</th>
                    <th>Cedula</th>
                    <th>Correo Electronico</th>
                    <th>Contraseña</th>
                    <th></th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_array($query)): ?>
                <tr>
                    <th><?= $row['primer_nombre']?></th>
                    <th><?= $row['segundo_nombre']?></th>
                    <th><?= $row['primer_apellido']?></th>
                    <th><?= $row['segundo_apellido']?></th>
                    <th><?= $row['cedula']?></th>
                    <th><?= $row['mail']?></th>
                    <th><?= $row['password']?></th>

                    <th><a href="actualizar.php?cedula=<?= $row['cedula']?>">Editar</a></th>
                    <th><a href="eliminar.php?cedula=<?= $row['cedula']?>">Eliminar</a></th>

                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>