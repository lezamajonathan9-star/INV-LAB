<?php
session_start();
include '../CONEXION/conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Asegúrate de que estos nombres coincidan con el 'name' de los inputs en el modal
    $id     = $_POST['id_marca'] ?? '';
    $marca = $_POST['NombreMarca'] ?? '';

   $estado = isset($_POST['EstadoMarca']) ? (int)$_POST['EstadoMarca'] : 1;

    if (empty($id)) {
       echo "<script>alert('Error: ID no recibido'); window.history.back();</script>";
       exit;
    }

    $sql = "UPDATE marca SET
                NombreMarca = ?,
                Estado = ?
            WHERE IdMarca = ?";

    if ($stmt = $conexion->prepare($sql)) {
        // CORRECCIÓN: "siii" -> string, int, int (estado), int (id)

        $stmt->bind_param("sii", $marca, $estado, $id);
        if ($stmt->execute()) {
            echo "<script>
                    alert('Actualizado con éxito');
                    window.location.href='admin_marcas.php';
                  </script>";
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>