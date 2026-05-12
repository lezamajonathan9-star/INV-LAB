<?php
session_start();
include '../CONEXION/conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id_usuario'] ?? '';

    if (!empty($id)) {
        // Hacemos un borrado lógico (ponemos Activo = 0)
        $sql = "UPDATE usuarios SET Activo = 0 WHERE IdUsuario = ?";

        if ($stmt = $conexion->prepare($sql)) {
            $stmt->bind_param("i", $id);

            if ($stmt->execute()) {
                echo "<script>
                        alert('Usuario eliminado correctamente');
                        window.location.href='admin_usuarios.php';
                      </script>";
            } else {
                echo "Error: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}
$conexion->close();
?>
