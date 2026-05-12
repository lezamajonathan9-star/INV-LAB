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


    $nombre        = $_POST['nombre'] ?? '';
    $descripcion   = $_POST['descripcion'] ?? '';
    $cantidad      = $_POST['cantidad'] ?? 0;
    $marca         = $_POST['marca'] ?? '';
$id_proveedor  = $_POST['proveedor'] ?? '';

    if (empty($nombre)) {
        die("Error: El campo Nombre es obligatorio.");
    }



    $ingresadoPor = $_SESSION['NombreCompleto'] ?? ($_SESSION['usuario_login'] ?? 'Sistema');

    $sql = "INSERT INTO ingreso (Nombre, Descripcion, Cantidad, Marca, Id_proveedor, Ingresado_por, FechaIngreso, Activo)
            VALUES (?, ?, ?, ?, ?, ?, NOW(),1 )";

    if ($stmt = $conexion->prepare($sql)) {

$proveedor = $_POST['proveedor'] ?? 0;
        $stmt->bind_param("ssiiis", $nombre, $descripcion, $cantidad, $marca, $id_proveedor, $ingresadoPor);


        if ($stmt->execute()) {
            $usuarioLog = $_SESSION['usuario_login'] ?? ($_SESSION['NombreCompleto'] ?? '');
            actualizarUsuarioUltimoLog($conexion, $usuarioLog);

            echo "<script>
                    alert('Producto registrado con éxito');
                    window.location.href='nuevoproducto.php';
                  </script>";
        } else {
            echo "Error al guardar: " . $stmt->error;
        }
        $stmt->close();
    } else {
        die("Error en la preparación: " . $conexion->error);
    }
    $conexion->close();
}
?>