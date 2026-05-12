<?php
session_start();
include '../CONEXION/conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id_usuario'];
    $actual = $_POST['pass_actual'];
    $nueva = $_POST['nueva_pass'];

    // 1. Verificar que la contraseña actual sea correcta en la BD
    $query = "SELECT Password FROM usuarios WHERE IdUsuario = '$id'";
    $res = $conexion->query($query);
    $fila = $res->fetch_assoc();

    if ($fila['Password'] === $actual) { // Cambia a password_verify si usas hash
        // 2. Actualizar a la nueva
        $update = "UPDATE usuarios SET Password = '$nueva' WHERE IdUsuario = '$id'";
        if ($conexion->query($update)) {
            echo "<script>alert('¡Contraseña actualizada!'); window.location.href='../PLANTILLA/tablero.php';</script>";
        }
    } else {
        echo "<script>alert('La contraseña actual es incorrecta.'); window.history.back();</script>";
    }
}
?>
