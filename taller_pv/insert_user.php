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

$sql = "INSERT INTO administrador VALUES ('$pr_nombre', '$se_nombre', '$pr_apellido', '$se_apellido', '$cedula', '$mail', '$clave')";
$query = mysqli_query($con, $sql);

if($query){
    Header("Location: index.php");
};
?>