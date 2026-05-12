<?php
include '../CONEXION/conexion.php';

$id = $_GET['id'] ?? 0;

// Consultar los datos de la orden
$sql = "SELECT * FROM ordendecompra WHERE Idordendecompra = $id";
$res = $conexion->query($sql);
$orden = $res->fetch_assoc();

if (!$orden) { die("Orden no encontrada."); }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Orden de Compra #<?php echo $id; ?></title>
    <link href="css/styles.css" rel="stylesheet" />
    <style>
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
            font-size: 16px;
            line-height: 24px;
            color: #555;
            background: white;
        }
        /* Esto hace que el botón no salga en la impresión */
        @media print {
            .no-print { display: none !important; }
            body { background: white; }
            .invoice-box { border: none; box-shadow: none; margin: 0; padding: 0; }
        }
    </style>
</head>
<body class="bg-light">
    <div class="container mt-5 mb-5">
        <div class="no-print text-end mb-3">
            <button onclick="window.print();" class="btn btn-danger">
                <i class="fas fa-file-pdf"></i> Exportar a PDF / Imprimir
            </button>
            <a href="ordencompra.php" class="btn btn-secondary">Volver</a>
        </div>

        <div class="invoice-box">
            <table class="table table-borderless">
                <tr>
                    <td style="width: 20%;">
                        <img src="../IMG/INVLAB.png" alt="Logo" style="width: 120px;">
                    </td>
                    <td style="vertical-align: middle;">
                        <h2 class="text-primary mb-0">ORDEN DE COMPRA </h2>
                        <small class="text-muted">  </small>
                    </td>
                    <td class="text-end" style="vertical-align: middle;">
                        <h4 class="mb-0">  </h4>
                        <span class="badge bg-dark"># <?php echo str_pad($orden['Idordendecompra'], 5, "0", STR_PAD_LEFT); ?></span><br>
                        <small>Emisión: <?php echo date("d/m/Y", strtotime($orden['FechaEmision'])); ?></small>
                    </td>
                </tr>
            </table>

            <hr>

            <div class="row mb-4">
                <div class="col-6">
                    <h6 class="text-primary">DATOS DEL PROVEEDOR</h6>
                    <strong>Nombre:</strong> <?php echo $orden['Proveedor']; ?><br>
                    <strong>Condición de Pago:</strong> <?php echo $orden['Condicionesdepago']; ?>
                </div>
                <div class="col-6 text-end">
                    <h6 class="text-primary">DETALLES DE SOLICITUD</h6>
                    <strong>Solicitado por:</strong> <?php echo $orden['Solicitado_por']; ?><br>
                    <strong>Estado Actual:</strong> <span class="badge bg-secondary"><?php echo $orden['EstadoOrden']; ?></span>
                </div>
            </div>

            <table class="table table-bordered">
                <thead class="bg-light">
                    <tr>
                        <th>Descripción del Producto / Activo</th>
                        <th class="text-center">Cantidad</th>
                        <th class="text-end">Precio Unit.</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <strong><?php echo $orden['Productoacomprar']; ?></strong><br>
                            <small class="text-muted"><?php echo $orden['Descripcion']; ?></small>
                        </td>
                        <td class="text-center"><?php echo $orden['Cantidad']; ?></td>
                        <td class="text-end">Lps. <?php echo number_format($orden['Precio'], 2); ?></td>
                        <td class="text-end">Lps. <?php echo number_format($orden['Precio'] * $orden['Cantidad'], 2); ?></td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-end"><strong>TOTAL GENERAL</strong></td>
                        <td class="text-end text-primary"><strong>Lps. <?php echo number_format($orden['Precio'] * $orden['Cantidad'], 2); ?></strong></td>
                    </tr>
                </tfoot>
            </table>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>


            <div class="mt-5 pt-5 text-center">
                <div class="row">
                    <div class="col-4">
                        <hr>
                        <small>Firma Autorizada</small>
                    </div>
                    <div class="col-4"></div>
                    <div class="col-4">
                        <hr>
                        <small>Recibido por (Proveedor)</small>
                    </div>
                </div>
            </div>
            
            <div class="mt-5 text-center">
                <small class="text-muted">  </small>

                
                

            </div>
        </div>
    </div>
</body>
</html>