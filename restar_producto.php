<?php
session_start();
include '../CONEXION/conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id_ingreso'];
    $cantidad_a_restar = (int)$_POST['cantidad_restar'];
    // Usamos tu variable de sesión del login
    $id_usuario = $_SESSION['id_usuario'];

    // 1. Actualizar stock global y acumulador[cite: 3]
    $sql = "UPDATE ingreso SET Cantidad = Cantidad - ?, Total_Salidas = Total_Salidas + ?
            WHERE IdIngreso = ? AND Cantidad >= ?";

    if ($stmt = $conexion->prepare($sql)) {
        $stmt->bind_param("iiii", $cantidad_a_restar, $cantidad_a_restar, $id, $cantidad_a_restar);

        if ($stmt->execute() && $stmt->affected_rows > 0) {
            // 2. Insertar en la tabla de retiros para control individual
            $sql_ins = "INSERT INTO retiros (IdIngreso, IdUsuario, CantidadRetirada) VALUES (?, ?, ?)";
            $stmt_ins = $conexion->prepare($sql_ins);
            $stmt_ins->bind_param("iii", $id, $id_usuario, $cantidad_a_restar);
            $stmt_ins->execute();

            echo "<script>alert('Salida registrada con éxito'); window.location.href='retiro_productos.php';</script>";
        } else {
            echo "<script>alert('Error: Stock insuficiente'); window.history.back();</script>";
        }
        $stmt->close();
    }
    $conexion->close();
}
?>
