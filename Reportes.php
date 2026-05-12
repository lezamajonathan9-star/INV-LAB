<?php
session_start();
include '../CONEXION/conexion.php';

// Inclusión de componentes y modales existentes
include '../MODALES/modal_salir.php';
include '../MODALES/modal_opciones.php';
include '../MODALES/modal_editar_usuario.php';
include '../MODALES/modal_resetpass.php';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Reportes Detallados - INV LAB</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>

<body class="sb-nav-fixed">

    <?php include '../INCLUDE/menusuperior.php'; ?>
    <?php include '../INCLUDE/barralateralizquierda.php'; ?>

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">
                <br>
                <h1 class="mt-4">Reportes de Inventario</h1>

                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div><i class="fas fa-file-invoice me-1"></i> <strong>Gestión de Reportes</strong></div>
                        <div class="d-flex align-items-center">
                            <button onclick="exportarTodo()" class="btn btn-success btn-sm me-3">
                                <i class="fas fa-file-excel"></i> Exportar Tabla
                            </button>

                            <form method="POST" action="reportes.php" class="d-flex align-items-center">
                                <input type="date" name="fecha_inicio" class="form-control form-control-sm me-2"
                                    value="<?php echo $_POST['fecha_inicio'] ?? ''; ?>">
                                <input type="date" name="fecha_fin" class="form-control form-control-sm me-2"
                                    value="<?php echo $_POST['fecha_fin'] ?? ''; ?>">
                                <button type="submit" class="btn btn-primary btn-sm me-1">Buscar</button>
                                <a href="reportes.php" class="btn btn-secondary btn-sm">Limpiar</a>
                            </form>
                        </div>
                    </div>

                    <div class="card-body">
                        <table id="datatablesSimple" class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Descripción</th>
                                    <th>Marca</th>
                                    <th>Cantidad</th>
                                    <th>Fecha</th>
                                    <th>Proveedor</th>
                                    <th style="width: 150px;">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql = "SELECT i.*, p.NombreProveedor, m.NombreMarca
                                        FROM ingreso i
                                        INNER JOIN proveedor p ON i.Id_proveedor = p.IdProveedor
                                        INNER JOIN marca m ON i.Marca = m.IdMarca
                                        WHERE i.Activo = 1";

                                if (!empty($_POST['fecha_inicio']) && !empty($_POST['fecha_fin'])) {
                                    $sql .= " AND DATE(i.FechaIngreso) BETWEEN '".$_POST['fecha_inicio']."' AND '".$_POST['fecha_fin']."'";
                                }

                                $resultado = $conexion->query($sql);
                                while ($fila = $resultado->fetch_assoc()) {
                                ?>
                                <tr>
                                    <td><?php echo $fila["Nombre"]; ?></td>
                                    <td><?php echo $fila["Descripcion"]; ?></td>
                                    <td><?php echo $fila["NombreMarca"]; ?></td>
                                    <td><?php echo $fila["Cantidad"]; ?></td>
                                    <td><?php echo $fila["FechaIngreso"]; ?></td>
                                    <td><?php echo $fila["NombreProveedor"]; ?></td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-info btn-sm text-white"
                                                onclick="verdetalle(<?php echo htmlspecialchars(json_encode($fila)); ?>)"
                                                title="Ver Información">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button onclick="exportarFila(this)" class="btn btn-success btn-sm"
                                                title="Exportar Excel">
                                                <i class="fas fa-file-excel"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card mb-4 shadow-sm border-danger">
                    <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            <strong>Productos Bajos en Stock (Menos de 5 unidades)</strong>
                        </div>
                        <button onclick="exportarBajoStock()" class="btn btn-light btn-sm text-danger fw-bold">
                            <i class="fas fa-file-excel me-1"></i> Exportar Lista Crítica
                        </button>
                    </div>
                    <div class="card-body">
                        <table id="tablaBajoStock" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Descripción</th>
                                    <th>Marca</th>
                                    <th>Cantidad</th>
                                    <th>Proveedor</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sqlBajo = "SELECT i.*, p.NombreProveedor, m.NombreMarca
                                            FROM ingreso i
                                            INNER JOIN proveedor p ON i.Id_proveedor = p.IdProveedor
                                            INNER JOIN marca m ON i.Marca = m.IdMarca
                                            WHERE m.Estado = 1 AND p.Estado = 1 AND i.Activo = 1 AND i.Cantidad < 5";

                                $resBajo = $conexion->query($sqlBajo);
                                if ($resBajo && $resBajo->num_rows > 0) {
                                    while ($bajo = $resBajo->fetch_assoc()) {
                                ?>
                                <tr>
                                    <td><?php echo $bajo["Nombre"]; ?></td>
                                    <td><?php echo $bajo["Descripcion"]; ?></td>
                                    <td><?php echo $bajo["NombreMarca"]; ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-danger"><?php echo $bajo["Cantidad"]; ?></span>
                                    </td>
                                    <td><?php echo $bajo["NombreProveedor"]; ?></td>
                                </tr>
                                <?php
                                    }
                                } else {
                                    echo "<tr><td colspan='5' class='text-center'>No hay productos con stock bajo.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
        <?php include '../INCLUDE/footer.php'; ?>
    </div>

    <div class="modal fade" id="verdetalle" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title"><i class="fas fa-info-circle me-2"></i>Detalles del Producto</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body" id="contenidoDetalle"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous">
    </script>
    <script src="js/scripts.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"
        crossorigin="anonymous"></script>
    <script src="js/datatables-simple-demo.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>

    <script>
    function verdetalle(datos) {
        let html = `
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><strong>Nombre:</strong> ${datos.Nombre}</li>
                    <li class="list-group-item"><strong>Descripción:</strong> ${datos.Descripcion}</li>
                    <li class="list-group-item"><strong>Marca:</strong> ${datos.NombreMarca}</li>
                    <li class="list-group-item"><strong>Cantidad:</strong> ${datos.Cantidad}</li>
                    <li class="list-group-item"><strong>Proveedor:</strong> ${datos.NombreProveedor}</li>
                    <li class="list-group-item"><strong>Fecha:</strong> ${datos.FechaIngreso}</li>
                </ul>`;
        document.getElementById('contenidoDetalle').innerHTML = html;
        var myModal = new bootstrap.Modal(document.getElementById('verdetalle'));
        myModal.show();
    }

    function exportarTodo() {
        var table = document.getElementById("datatablesSimple");
        var clone = table.cloneNode(true);
        var rows = clone.rows;
        for (var i = 0; i < rows.length; i++) {
            rows[i].deleteCell(-1);
        }
        var wb = XLSX.utils.table_to_book(clone, {
            sheet: "Inventario"
        });
        XLSX.writeFile(wb, "Reporte_General_InvLab.xlsx");
    }

    function exportarFila(btn) {
        var row = btn.closest("tr");
        var nombre = row.cells[0].innerText;
        var tableTemp = document.createElement("table");
        var header = document.querySelector("#datatablesSimple thead tr").cloneNode(true);
        header.deleteCell(-1);
        tableTemp.appendChild(header);
        var rowClone = row.cloneNode(true);
        rowClone.deleteCell(-1);
        tableTemp.appendChild(rowClone);
        var wb = XLSX.utils.table_to_book(tableTemp, {
            sheet: "Detalle"
        });
        XLSX.writeFile(wb, "Detalle_" + nombre.replace(/\s+/g, '_') + ".xlsx");
    }

    function exportarBajoStock() {
        var table = document.getElementById("tablaBajoStock");
        var wb = XLSX.utils.table_to_book(table, {
            sheet: "Bajo Stock"
        });
        XLSX.writeFile(wb, "Productos_Bajo_Stock_InvLab.xlsx");
    }
    </script>
</body>

</html>
