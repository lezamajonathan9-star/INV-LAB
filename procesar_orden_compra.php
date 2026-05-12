<?php
session_start();
include '../CONEXION/conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. CAPTURAR DATOS
    $idproveedor    = $_POST['IdProveedor'] ?? 0;
    $fechaorden     = $_POST['FechaOrden'] ?? '';
    $producto       = $_POST['Producto'] ?? '';
    $cantidad       = $_POST['Cantidad'] ?? 0;
    $precio         = $_POST['PrecioUnitario'] ?? 0.00;
    $condicionpago  = $_POST['CondicionPago'] ?? '';
   // $estado         = $_POST['EstadoCompra'] ?? '';
   $estado = 'pendiente';
    $notas          = $_POST['Notas'] ?? '';

    // Capturamos el nombre que enviamos desde el input hidden
    $nombreSolicitante = $_POST['NombreSolicitante'];

    // 2. OBTENER NOMBRE DEL PROVEEDOR
    $resProv = $conexion->query("SELECT NombreProveedor FROM proveedor WHERE IdProveedor = $idproveedor");
    $nombreProveedor = ($resProv->num_rows > 0) ? $resProv->fetch_assoc()['NombreProveedor'] : 'Desconocido';

    // 3. LA CONSULTA SQL (Ajustada: 10 columnas = 10 signos '?')
    $sql = "INSERT INTO ordendecompra (
                Idproveedor, Proveedor, FechaEmision,
                Condicionesdepago, EstadoOrden, Productoacomprar,
                Descripcion, Cantidad, Solicitado_por, Precio
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    if ($stmt = $conexion->prepare($sql)) {
        // i = int, s = string, d = double
        // i s s s s s s i s d  (10 parámetros)
        $stmt->bind_param("issssssisd",
            $idproveedor,
            $nombreProveedor,
            $fechaorden,
            $condicionpago,
            $estado,
            $producto,
            $notas,
            $cantidad,
            $nombreSolicitante,
            $precio
        );

        if ($stmt->execute()) {
            echo "<script>alert('Orden de Compra guardada con éxito'); window.location.href='ordencompra.php';</script>";
        } else {
            echo "Error al ejecutar: " . $stmt->error;
        }
    }
}
