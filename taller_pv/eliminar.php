<?php
include ("conexion.php");

$con = conexion();

$cedula = $_GET['cedula'];

$sql = "DELETE FROM administrador WHERE cedula='$cedula'";
$query = mysqli_query($con, $sql);

if($query){
    Header("Location: index.php");
}
?>