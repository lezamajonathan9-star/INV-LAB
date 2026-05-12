<?php
session_start();
include '../CONEXION/conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
$id = $_POST['id_ingreso'] ?? '';

    // 1. Recibir los datos del formulario del modal

    $id          = $_POST['id_ingreso'] ?? '';
    $nombre      = $_POST['nombre'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $marca       = $_POST['marca'] ?? '';
    $cantidad    = $_POST['cantidad'] ?? 0;
    $proveedor   = $_POST['proveedor'] ?? '';


    // 2. Preparar la consulta SQL de actualización

    $sql = "UPDATE ingreso SET
                Nombre = ?,
                Descripcion = ?,
                Marca = ?,
                Cantidad = ?,
                Proveedor = ?

            WHERE IdIngreso = ?";

    if ($stmt = $conexion->prepare($sql)) {


        //SSSSSI
        //STRING X4 INTERGER
        $stmt->bind_param("sssisi", $nombre, $descripcion, $marca, $cantidad, $proveedor, $id);

        // 4. Ejecutar y dar respuesta
        if ($stmt->execute()) {
            echo "<script>
                    alert('Registro actualizado correctamente por ');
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
