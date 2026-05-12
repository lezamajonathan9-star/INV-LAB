<?php
session_start();
include '../CONEXION/conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. CAPTURAR DATOS: Deben coincidir con el atributo 'name' de admin_marcasphp
    $nombremarca        = $_POST['NombreMarca'] ?? '';
    $estado     = $_POST['EstadoMarca'] ?? '';
    $fechacreacion     = $_POST['FechaCreacion'] ?? '';




    $sql = "INSERT INTO marca (NombreMarca, Estado,FechaCreacion)
            VALUES (?, ?, NOW())";

    if ($stmt = $conexion->prepare($sql)) {


        $stmt->bind_param("si", $nombremarca, $estado);

        // 4.
        if ($stmt->execute()) {
            echo "<script>
                    alert('Marca registrado con éxito');
                    window.location.href='admin_marcas.php';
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
