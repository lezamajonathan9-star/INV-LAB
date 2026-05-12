<?php
include '../CONEXION/conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id_usuario'];
    $foto = $_FILES['foto'];

    $directorio = "../FOTOS_PERFIL_USUARIOS/";
    if (!file_exists($directorio)) { mkdir($directorio, 0777, true); }

    $extension = pathinfo($foto['name'], PATHINFO_EXTENSION);
    $nombre_archivo = "user_" . $id . "_" . time() . "." . $extension;
    $ruta_final = $directorio . $nombre_archivo;

    if (move_uploaded_file($foto['tmp_name'], $ruta_final)) {
        $sql = "UPDATE usuarios SET FotoPerfil = ? WHERE IdUsuario = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("si", $nombre_archivo, $id);

//$_SESSION['FotoPerfil'] = $nombre_archivo;
//$_SESSION['FotoPerfil'] = $nombre_archivo;

        if ($stmt->execute()) {
            echo "Foto de perfil actualizada correctamente";
        } else {
            echo "Error al actualizar base de datos";
        }
    } else {
        echo "Error al subir el archivo";
    }
}
?>