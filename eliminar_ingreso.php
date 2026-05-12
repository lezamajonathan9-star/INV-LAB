<?php
session_start();
include '../CONEXION/conexion.php';

function actualizarUsuarioUltimoLog($conexion, $usuario)
{
    if (empty($usuario)) {
        return;
    }

    $sqlExiste = "SELECT 1
                  FROM INFORMATION_SCHEMA.COLUMNS
                  WHERE TABLE_SCHEMA = DATABASE()
                    AND TABLE_NAME = 'product_activity_log'
                    AND COLUMN_NAME = 'Usuario'
                  LIMIT 1";

    $resultadoExiste = $conexion->query($sqlExiste);
    if ($resultadoExiste && $resultadoExiste->num_rows > 0) {
        $sqlLog = "UPDATE `product_activity_log` SET `Usuario` = ? ORDER BY `LogId` DESC LIMIT 1";
        if ($stmtLog = $conexion->prepare($sqlLog)) {
            $stmtLog->bind_param("s", $usuario);
            $stmtLog->execute();
            $stmtLog->close();
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id_eliminar'] ?? '';

    if (empty($id)) {
        die("Error: ID no recibido.");
    }

    // Cambiamos el estado a 0 en lugar de borrar
    $sql = "UPDATE ingreso SET Activo = 0 WHERE IdIngreso = ?";

    if ($stmt = $conexion->prepare($sql)) {
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            $usuarioLog = $_SESSION['usuario_login'] ?? ($_SESSION['NombreCompleto'] ?? '');
            actualizarUsuarioUltimoLog($conexion, $usuarioLog);

            echo "<script>
                    alert('Registro eliminado correctamente');
                    window.location.href='nuevoproducto.php';
                  </script>";
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    }
    $conexion->close();
}
?>
