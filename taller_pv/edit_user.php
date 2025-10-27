<?php
include ("conexion.php");

$con = conexion();

$pr_nombre = $_POST['p_nombre'];
$se_nombre = $_POST['s_nombre'];
$pr_apellido = $_POST['p_apellido'];
$se_apellido = $_POST['s_apellido'];
$cedula = $_POST['cedula'];
$mail = $_POST['mail'];
$clave = $_POST['clave'];

$sql = "UPDATE administrador SET primer_nombre='$pr_nombre', segundo_nombre='$se_nombre', primer_apellido='$pr_apellido', segundo_apellido='$se_apellido', cedula='$cedula', mail='$mail', password='$clave' WHERE cedula='$cedula'";
$query = mysqli_query($con, $sql);

if($query){
    Header("Location: index.php");
}
?>