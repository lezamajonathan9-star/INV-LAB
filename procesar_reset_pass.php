<?php
session_start();
include '../CONEXION/conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id_usuario_reset'];
    $pass_plana = $_POST['nueva_password'];

    if (!empty($id) && !empty($pass_plana)) {
        // Encriptación segura (BCRYPT)
        $pass_encriptada = password_hash($pass_plana, PASSWORD_DEFAULT);

        $sql = "UPDATE usuarios SET contrasena = ? WHERE IdUsuario = ?";

        if ($stmt = $conexion->prepare($sql)) {
            $stmt->bind_param("si", $pass_encriptada, $id);

            if ($stmt->execute()) {
                echo "<script>
                        alert('Contraseña actualizada correctamente.');
                        window.location.href='admin_usuarios.php';
                      </script>";
            } else {
                echo "Error al actualizar: " . $stmt->error;
            }
            $stmt->close();
        }
    } else {
        echo "Datos incompletos.";
    }
    $conexion->close();
}
?>
