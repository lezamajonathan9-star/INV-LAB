<?php
session_start();
include '../CONEXION/conexion.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM requisicion WHERE IdRequisicion = $id";
    $res = $conexion->query($sql);
    $datos = $res->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Requisición #<?php echo $id; ?></title>
    <style>
    /* Estilos para pantalla y PDF */
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        padding: 30px;
        line-height: 1.6;
    }

    .hoja {
        border: 1px solid #ddd;
        padding: 40px;
        width: 800px;
        margin: auto;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .encabezado {
        display: flex;
        justify-content: space-between;
        border-bottom: 3px solid #ffc107;
        padding-bottom: 10px;
    }

    .logo img {
        max-height: 80px;
    }

    .titulo {
        text-align: right;
    }

    .tabla {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .tabla th,
    .tabla td {
        border: 1px solid #eee;
        padding: 12px;
        text-align: left;
    }

    .tabla th {
        background-color: #f9f9f9;
        width: 30%;
    }

    .firmas {
        margin-top: 60px;
        display: flex;
        justify-content: space-around;
        text-align: center;
    }

    .linea {
        border-top: 1px solid #000;
        width: 200px;
        margin-bottom: 5px;
    }

    /* EL TRUCO: Ocultar botones al imprimir */
    @media print {
        .no-imprimir {
            display: none !important;
        }

        .hoja {
            border: none;
            box-shadow: none;
            width: 100%;
        }

        body {
            padding: 0;
        }
    }
    </style>
</head>

<body>

    <div class="no-imprimir" style="text-align: center; margin-bottom: 20px;">
        <button onclick="window.print();"
            style="padding: 10px 20px; cursor: pointer; background: #ffc107; border: none; font-weight: bold;">
            🖨️ IMPRIMIR / GUARDAR PDF
        </button>
        <button onclick="window.close();" style="padding: 10px 20px; cursor: pointer;">CERRAR</button>
    </div>

    <div class="hoja">
        <div class="encabezado">
            <div class="logo">
                <img src="../IMG/INVLAB.png" alt="Logo">
            </div>
            <div class="titulo">
                <h1 style="margin:0; color:#ffc107;">REQUISICIÓN</h1>
                <p style="margin:0;">Número: <b>#<?php echo $id; ?></b></p>
                <p style="margin:0;">Fecha: <?php echo date('d/m/Y'); ?></p>
            </div>
        </div>

        <table class="tabla">
            <tr>
                <th>SOLICITANTE</th>
                <td><?php echo $datos['Solicitado_por']; ?></td>
            </tr>
            <tr>
                <th>FECHA LÍMITE</th>
                <td><?php echo $datos['FechaSolicitud']; ?></td>
            </tr>
            <tr>
                <th>PRIORIDAD</th>
                <td><?php echo $datos['Prioridad']; ?></td>
            </tr>
            <tr>
                <th>ARTÍCULO</th>
                <td><?php echo $datos['Descripcion']; ?></td>
            </tr>
            <tr>
                <th>CANTIDAD</th>
                <td><?php echo $datos['Cantidad']; ?></td>
            </tr>
            <tr>
                <th style="height: 80px;">JUSTIFICACIÓN</th>
                <td><?php echo $datos['Justificacion']; ?></td>
            </tr>
        </table>

        <div class="firmas">
            <div>
                <div class="linea"></div>
                <p>Solicitante</p>
            </div>
            <div>
                <div class="linea"></div>
                <p>Autorización</p>
            </div>
        </div>
    </div>

    <script>
    window.onload = function() {
        // Descomenta la siguiente línea si quieres que se abra el cuadro apenas cargue
        window.print();
    }
    </script>
</body>

</html>