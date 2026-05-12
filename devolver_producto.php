<?php
session_start();
include '../CONEXION/conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Es vital que estos nombres coincidan con los 'name' de los inputs del modal
    $id_retiro = $_POST['id_retiro_modal'];
    $id_ingreso = $_POST['id_ingreso_modal'];
    $cantidad_a_devolver = (int)$_POST['cantidad_devolver'];

    // 1. Validar saldo pendiente
    $sql_val = "SELECT (CantidadRetirada - CantidadDevuelta) as Pendiente FROM retiros WHERE IdRetiro = ?";
    $stmt_val = $conexion->prepare($sql_val);
    $stmt_val->bind_param("i", $id_retiro);
    $stmt_val->execute();
    $res = $stmt_val->get_result()->fetch_assoc();

    if (!$res || $cantidad_a_devolver > $res['Pendiente']) {
        $max = $res ? $res['Pendiente'] : 0;
        echo "<script>alert('Error: Máximo permitido: $max'); window.history.back();</script>";
    } else {
        // 2. Sumar al stock global[cite: 2]
        $sql_upd = "UPDATE ingreso SET Cantidad = Cantidad + ? WHERE IdIngreso = ?";
        $stmt_upd = $conexion->prepare($sql_upd);
        $stmt_upd->bind_param("ii", $cantidad_a_devolver, $id_ingreso);

        // 3. Actualizar la tabla retiros[cite: 2]
        $sql_ret = "UPDATE retiros SET CantidadDevuelta = CantidadDevuelta + ? WHERE IdRetiro = ?";
        $stmt_ret = $conexion->prepare($sql_ret);
        $stmt_ret->bind_param("ii", $cantidad_a_devolver, $id_retiro);

        if ($stmt_upd->execute() && $stmt_ret->execute()) {
            echo "<script>alert('Devolución exitosa.'); window.location.href='devolucion_producto.php';</script>";
        }
    }
}
?>
