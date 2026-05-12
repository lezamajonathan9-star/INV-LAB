<?php
session_start();
include '../CONEXION/conexion.php';
?>
<?php
include '../MODALES/modal_salir.php';
?>

<?php
include '../MODALES/modal_opciones.php';
?>

<?php
include '../MODALES/modal_editar_usuario.php';
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>ADMIN USUARIOS</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>

<body class="sb-nav-fixed">

    <?php
include '../INCLUDE/menusuperior.php';
?>


    <?php
include '../INCLUDE/barralateralizquierda.php';
?>


    <?php
include '../MODALES/modal_resetpass.php';
?>

    <div id="layoutSidenav_content"></div>



    <div class="container-fluid px-4">
        <br>






        <br>
        <br>
        <br>
        <main>


            <div class="container-fluid px-4">
                <h1 class="mt-4"><i class="fas fa-clipboard-list"></i> Requisición de Materiales / Activos</h1>

                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-warning text-dark">
                        <i class="fas fa-file-signature me-1"></i> Nueva Solicitud Interna
                    </div>
                    <div class="card-body">
                        <form method="POST" action="procesar_requi.php">
                            <div class="row g-3">

                                <div class="col-md-4">
                                    <label class="form-label font-weight-bold">Solicitante</label>
                                    <input type="text" class="form-control bg-light"
                                        value="<?php echo htmlspecialchars($_SESSION['NombreCompleto'] ?? 'Usuario', ENT_QUOTES, 'UTF-8'); ?>"
                                        readonly>

                                    <input type="hidden" name="UsuarioSolicitante"
                                        value="<?php echo htmlspecialchars($_SESSION['NombreCompleto'] ?? 'Usuario', ENT_QUOTES, 'UTF-8'); ?>">
                                </div>


                                <div class="col-md-4">
                                    <label class="form-label font-weight-bold">Prioridad</label>
                                    <select name="Prioridad" class="form-select" required>
                                        <option value="Normal">Normal</option>
                                        <option value="Urgente">Urgente (Crítico)</option>
                                        <option value="Stock">Reposición de Stock</option>
                                    </select>
                                </div>

                                <div class="col-md-8">
                                    <label class="form-label font-weight-bold">Descripción del Artículo /
                                        Repuesto</label>
                                    <input type="text" name="descripcion" class="form-control" placeholder=" " required>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label font-weight-bold">Cantidad</label>
                                    <input type="number" name="Cantidad" class="form-control" min="1" value="1"
                                        required>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label font-weight-bold">Fecha Límite</label>
                                    <input type="date" name="FechaNecesaria" class="form-control"
                                        value="<?php echo date('Y-m-d'); ?>" required>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label font-weight-bold">Justificación de la Requisición</label>
                                    <textarea name="justificacion" class="form-control" rows="3"
                                        placeholder="Explique por qué es necesario este activo" required></textarea>
                                </div>

                                <div class="col-12 text-end mt-4">
                                    <hr>
                                    <a href="menu.php" class="btn btn-secondary me-2">
                                        <i class="fas fa-arrow-left"></i> Volver
                                    </a>
                                    <button type="submit" class="btn btn-warning px-5 font-weight-bold">
                                        <i class="fas fa-paper-plane"></i> Enviar
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <?php
// Consulta simple sin JOIN
$sqlReq = "SELECT * FROM requisicion ORDER BY IdRequisicion DESC";
?>
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-dark text-white">
                    <i class="fas fa-list me-1"></i> Historial de Requisiciones
                </div>
                <div class="card-body">
                    <table id="datatablesSimple">
                        <thead>
                            <tr>
                                <th>Solicitante</th>

                                <th>Fecha Límite</th>
                                <th>Artículo</th>

                                <th>Cantidad</th>
                                <th>Prioridad</th>
                                <th class="text-center">Acción</th>
                            </tr>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
    $resReq = $conexion->query($sqlReq);
    if($resReq && $resReq->num_rows > 0){
        while($row = $resReq->fetch_assoc()){
    ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['Solicitado_por']); ?></td>
                                <td><?php echo $row['FechaSolicitud']; ?></td>
                                <td><?php echo htmlspecialchars($row['Descripcion']); ?></td>
                                <td><?php echo $row['Cantidad']; ?></td>
                                <td>
                                    <?php if($row['Prioridad'] == 'Urgente'): ?>
                                    <span class="badge bg-danger">Urgente</span>
                                    <?php else: ?>
                                    <span class="badge bg-info text-dark"><?php echo $row['Prioridad']; ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <a href="reporte_requi.php?id=<?php echo $row['IdRequisicion']; ?>" <a
                                        href="reporte_requi.php?id=<?php echo $row['IdRequisicion']; ?>" target="_blank"
                                        class="btn btn-outline-primary btn-sm" title="Ver Reporte">
                                        <i class="fas fa-file-pdf"></i>
                                    </a>
                                    </a>

                                    <a href="../EXPORTAR_EXCEL/exportar_requi_excel.php?id=<?php echo $row['IdRequisicion']; ?>"
                                        class="btn btn-outline-success btn-sm" title="Exportar Excel">
                                        <i class="fas fa-file-excel"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php
        }
    }
    ?>
                        </tbody>


                    </table>
                </div>
            </div>

            <br>
            <br>
            <br>
            <br><br>
            <br>
            <br>
            <br><br>
            <br>
            <br>
            <br><br>
            <br>
            <br>
            <br><br>
            <br>
            <br>
            <br><br>
            <br>
            <br>
            <br><br>
            <br>
            <br>
            <br>
        </main>

        <?php
            include '../INCLUDE/footer.php';
            ?>
    </div>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous">
    </script>
    <script src="js/scripts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    <script src="assets/demo/chart-area-demo.js"></script>
    <script src="assets/demo/chart-bar-demo.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"
        crossorigin="anonymous"></script>
    <script src="js/datatables-simple-demo.js"></script>






</body>

</html>