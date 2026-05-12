<?php
session_start();
include '../CONEXION/conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST['NombreProveedor'] ?? '';
    $num_tel = $_POST['NumeroProveedor'] ?? '';

    // FORZAMOS el estado a 1 (Activo) para todo registro nuevo
    $estado = 1;

    if (empty($nombre)) {
        echo "<script>alert('El nombre es obligatorio'); window.history.back();</script>";
        exit;
    }

    // La consulta con 3 signos de pregunta
    $sql = "INSERT INTO proveedor (NombreProveedor, NumeroTelefono, FechaCreacion, Estado)
            VALUES (?, ?, NOW(), ?)";

    if ($stmt = $conexion->prepare($sql)) {
        // "sii" -> String (nombre), Integer (teléfono), Integer (estado)
        $stmt->bind_param("sii", $nombre, $num_tel, $estado);

        if ($stmt->execute()) {
            echo "<script>
                    alert('Proveedor registrado con éxito como ACTIVO');
                    window.location.href='admin_proveedores.php';
                  </script>";
        } else {
            echo "Error al registrar: " . $stmt->error;
        }
        $stmt->close();
    }
    $conexion->close();
}
?>
