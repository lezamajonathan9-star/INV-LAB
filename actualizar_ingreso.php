<?php
session_start();
// Si quieres que solo usuarios logueados vean la página, puedes agregar:
if (!isset($_SESSION['NombreCompleto'])) {
    header("Location: ../LOGIN/login.php");
    exit();
}
?>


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
    $id = $_POST['id_ingreso'] ?? '';

    // 1. Recibir los datos del formulario del modal

    $nombre      = $_POST['nombre'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $marca       = $_POST['marca'] ?? '';
    $cantidad    = $_POST['cantidad'] ?? 0;
    $id_proveedor = $_POST['proveedor'] ?? '';


    // 2. Preparar la consulta SQL de actualización

    $sql = "UPDATE ingreso SET
                Nombre = ?,
                Descripcion = ?,
                Marca = ?,
                Cantidad = ?,
                Id_Proveedor = ?

            WHERE IdIngreso = ?";

    if ($stmt = $conexion->prepare($sql)) {



        $stmt->bind_param("ssiiii", $nombre, $descripcion, $marca, $cantidad, $id_proveedor, $id);


        if ($stmt->execute()) {
            $usuarioLog = $_SESSION['usuario_login'] ?? ($_SESSION['NombreCompleto'] ?? '');
            actualizarUsuarioUltimoLog($conexion, $usuarioLog);

            echo "<script>
                    alert('Registro actualizado correctamente  ');
                    window.location.href='nuevoproducto.php';
                  </script>";
        } else {
            echo "Error al actualizar: " . $stmt->error;
        }

        $stmt->close();
    } else {
        die("Error en la preparación: " . $conexion->error);
    }

    $conexion->close();
}
?>