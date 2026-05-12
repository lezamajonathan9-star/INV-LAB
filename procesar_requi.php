<?php
session_start();
include '../CONEXION/conexion.php';



   if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Capturamos el nombre enviado desde el campo oculto
    $Usuario_solicitante = $_POST['UsuarioSolicitante'];
    $prioridad = $_POST['Prioridad'];
    $articulo = $_POST['descripcion'];
    $cantidad = $_POST['Cantidad'];
    $fechaLimite = $_POST['FechaNecesaria'];
    $justificacion = $_POST['justificacion'];

    // La consulta debe tener 6 parámetros (?) para coincidir con las columnas
    $sql = "INSERT INTO requisicion (Solicitado_por, Prioridad, Descripcion, Cantidad, FechaSolicitud, Justificacion)
            VALUES (?, ?, ?, ?, ?, ?)";

    if ($stmt = $conexion->prepare($sql)) {
        // "sssiss" = string, string, string, integer, string, string
        $stmt->bind_param("sssiss", $Usuario_solicitante, $prioridad, $articulo, $cantidad, $fechaLimite, $justificacion);

        if ($stmt->execute()) {
            echo "<script>alert('Requisición registrada con éxito'); window.location.href='requi.php';</script>";
        } else {
            echo "Error: " . $stmt->error;
        }
    }
}