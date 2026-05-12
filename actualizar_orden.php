<?php
include '../CONEXION/conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id       = $_POST['id_orden'];
    $producto = $_POST['producto'];
    // Si llegan vacíos, les ponemos 0 para que la BD no dé error
    $cantidad = !empty($_POST['cantidad']) ? $_POST['cantidad'] : 0;
   // $precio   = !empty($_POST['precio']) ? $_POST['precio'] : 0.00;
    $precio   = $_POST['precio'];
    $estado   = $_POST['estado'];
    $notas    = $_POST['notas'];

    // VALIDACIÓN: Si el ID está vacío, algo falló en el modal
   if (empty($id)) {
        echo "<script>alert('Error: No se recibió el ID'); window.history.back();</script>";
        exit();
    }

    $$sql = "UPDATE ordendecompra SET
            Productoacomprar = ?,
            Cantidad = ?,
            Precio = ?,
            EstadoOrden = ?,
            Descripcion = ?
            WHERE Idordendecompra = ?";

    if ($stmt = $conexion->prepare($sql)) {
        $stmt->bind_param("sidssi", $producto, $cantidad, $precio, $estado, $notas, $id);

        if ($stmt->execute()) {
            // VERIFICAR SI REALMENTE SE MODIFICÓ ALGO
            if ($stmt->affected_rows > 0) {
                echo "<script>alert('Registro actualizado correctamente'); window.location.href='ordencompra.php';</script>";
            } else {
                // Si affected_rows es 0, puede ser que los datos sean idénticos a los de la BD
                echo "<script>alert('No se realizaron cambios (los datos son iguales o el ID no existe)'); window.location.href='ordencompra.php';</script>";
            }
        } else {
            echo "Error en ejecución: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Error en preparación: " . $conexion->error;
    }
}
?>
