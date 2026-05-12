<?php
session_start();
include '../CONEXION/conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id      = $_POST['id_usuario'] ?? '';
    $nombre  = $_POST['NombreCompleto'] ?? '';
    $login   = $_POST['Usuario'] ?? '';
    $rol     = $_POST['Rol'] ?? '';
    $activo  = $_POST['Activo'] ?? '';

    if (empty($id)) {
        echo "<script>alert('Error: ID no recibido'); window.history.back();</script>";
        exit;
    }

    // Consulta SQL ajustada a tu tabla 'usuarios'
    $sql = "UPDATE usuarios SET
                NombreCompleto = ?,
                Usuario = ?,
                Rol = ?,
                Activo = ?
            WHERE IdUsuario = ?";

    if ($stmt = $conexion->prepare($sql)) {
        // sssii -> string, string, string, int (activo), int (id)
        $stmt->bind_param("sssii", $nombre, $login, $rol, $activo, $id);

        if ($stmt->execute()) {
            echo "<script>
                    alert('Usuario actualizado correctamente');
                    window.location.href='admin_usuarios.php';
                  </script>";
        } else {
            echo "Error al actualizar: " . $stmt->error;
        }
        $stmt->close();
    }
}
$conexion->close();
?>
