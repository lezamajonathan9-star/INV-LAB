<?php
session_start();
include '../CONEXION/conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. CAPTURAR DATOS: Deben coincidir con el atributo 'name' de admin_usuarios.php
    $nombre        = $_POST['NombreCompleto'] ?? '';
    $usuario   = $_POST['Usuario'] ?? '';
    $pass_encriptada     = $_POST['Contrasena'] ?? 0;
    $rol         = $_POST['Rol'] ?? '';
    $estado     = $_POST['Activo'] ?? '';
    $fechacreacion     = $_POST['FechaCreacion'] ?? '';
   // $ingresado_por = "Jonathan Lezama"; // O $_SESSION['usuario'] si ya tienes login

    
    // Encriptamos la contraseña antes de guardarla
    $pass_encriptada = password_hash($pass_plana, PASSWORD_DEFAULT);

    // VALIDACIÓN BÁSICA: Evita que se envíe si el nombre está vacío
    if (empty($nombre)) {
        die("Error: El campo Nombre es obligatorio.");
    }

    // 2. LA CONSULTA: 6 columnas declaradas = 6 valores en VALUES (5 '?' + NOW())
    // Asegúrate de que la columna 'Marca' exista en tu tabla MySQL
    $sql = "INSERT INTO usuarios (NombreCompleto, Usuario, contrasena , Rol,FechaCreacion, Activo)
            VALUES (?, ?, ?, ?,NOW(),?)";

    if ($stmt = $conexion->prepare($sql)) {

        // 3. VINCULAR: "ssisss" (string, string, integer, string, string, string)
        // El orden debe ser EXACTO al de los paréntesis del INSERT anterior
        $stmt->bind_param("sssss", $nombre, $usuario, $pass_encriptada , $rol, $estado);

        // 4.
        if ($stmt->execute()) {
            echo "<script>
                    alert('Uusarios registrado con éxito');
                    window.location.href='admin_usuarios.php';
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