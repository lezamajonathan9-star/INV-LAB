<?php
include '../CONEXION/conexion.php';
$sql = "SELECT Nombre, Cantidad FROM ingreso WHERE Cantidad < 5 AND Activo = 1";
$res = $conexion->query($sql);
$productos = [];
while($r = $res->fetch_assoc()) { $productos[] = $r; }
echo json_encode(['total' => count($productos), 'productos' => $productos]);
?>