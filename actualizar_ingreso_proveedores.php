<?php
session_start();
include '../CONEXION/conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Asegúrate de que estos nombres coincidan con el 'name' de los inputs en el modal
    $id     = $_POST['id_proveedor'] ?? '';
    $nombre = $_POST['NombreProveedor'] ?? '';
    $numero = $_POST['NumeroProveedor'] ?? '';
   $estado = isset($_POST['EstadoProveedor']) ? (int)$_POST['EstadoProveedor'] : 1;

    if (empty($id)) {
       echo "<script>alert('Error: ID no recibido'); window.history.back();</script>";
       exit;
    }

    $sql = "UPDATE proveedor SET
                NombreProveedor = ?,
                NumeroTelefono = ?,
                Estado = ?
            WHERE IdProveedor = ?";

    if ($stmt = $conexion->prepare($sql)) {
        // CORRECCIÓN: "siii" -> string, int, int (estado), int (id)

        $stmt->bind_param("siii", $nombre, $numero, $estado, $id);
        if ($stmt->execute()) {
            echo "<script>
                    alert('Actualizado con éxito');
                    window.location.href='admin_proveedores.php';
                  </script>";
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>