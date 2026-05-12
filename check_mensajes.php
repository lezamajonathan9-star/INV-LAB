<?php
// check_mensajes.php
include '../CONEXION/conexion.php';

// Consultamos si hay productos con stock crítico (5 o menos)
$sql = "SELECT COUNT(*) as bajo_stock FROM productos WHERE Cantidad <= 5";
$resultado = $conexion->query($sql);
$datos = $resultado->fetch_assoc();

$totalBajos = $datos['bajo_stock'];

// Definimos el mensaje y el color según el estado
if ($totalBajos > 0) {
    $mensaje = "Recuerda comprar los productos bajos en stock.";
    $color = "#f6c23e"; // Amarillo/Naranja de advertencia
} else {
    $mensaje = "El inventario está al día. No hay compras pendientes.";
    $color = "#ffffff"; // Blanco (normal)
}

echo json_encode([
    'total' => $totalBajos,
    'mensaje' => $mensaje,
    'color' => $color
]);