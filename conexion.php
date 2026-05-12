<?php


$server = "localhost";
$user = "root";
$pass = "";

$db ="bd_lab-inv";



$conexion = new mysqli($server, $user, $pass, $db,3306);

if  ($conexion ->connect_errno){

die ("conexion fallida" . $conexion->connect_errno);
}else{
   $conexion->set_charset("utf8");
   // echo "conectado";
}

?>