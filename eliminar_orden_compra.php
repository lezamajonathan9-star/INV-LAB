<?php
session_start();
include '../CONEXION/conexion.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Eliminación lógica: UPDATE en lugar de DELETE
    $sql = "UPDATE ordendecompra SET Activo = 0 WHERE Idordendecompra = ?";

    if ($stmt = $conexion->prepare($sql)) {
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            echo "<script>
                    alert('Orden ocultada correctamente.');
                    window.location.href='ordencompra.php';
                  </script>";
        } else {
            echo "Error al actualizar: " . $conexion->error;
        }
        $stmt->close();
    }
}
$conexion->close();
?>
