<?php
include("conexion.php");
$con = conexion();

$email = $_POST['email'];
$clave = $_POST['contraseña'];

$sql = "SELECT * FROM administrador WHERE mail='$email' AND password='$clave'";
$query = mysqli_query($con, $sql);

if (mysqli_num_rows($query) > 0) {
    echo "<script>window.location='index.php';</script>";
} else {
    echo "<script>alert('Correo o contraseña incorrectos'); window.location='login.php';</script>";
}
?>
