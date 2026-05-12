<?php
header('Content-Type: application/json; charset=utf-8');

include '../CONEXION/conexion.php';

if (!isset($conexion) || $conexion->connect_error) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error de conexión a la base de datos.'
    ]);
    exit;
}

$sql = "SELECT *
        FROM product_activity_log 
        ORDER BY Fecha DESC";

$result = $conexion->query($sql);

if ($result === false) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'No se pudo cargar el historial de actividad.'
    ]);
    exit;
}

$logs = [];
while ($row = $result->fetch_assoc()) {
    $logs[] = $row;
}

echo json_encode([
    'success' => true,
    'data' => $logs
]);