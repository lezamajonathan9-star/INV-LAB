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

<?php
include '../MODALES/modal_eliminar_orden_compra.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>ORDEN DE COMPRA</title>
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

    <br>
    <br>
    <br>

    <div class="card mb-4">

        <div class="card-header">
            <i class="fas fa-plus me-1"></i>
        </div>




        <div class="container-fluid px-4">
            <h1 class="mt-4"><i class="fas fa-shopping-cart"></i> Generar Orden de Compra</h1>

            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-dark text-white">
                    <i class="fas fa-file-invoice-dollar me-1"></i> Nueva Orden de Compra
                </div>
                <div class="card-body">
                    <form method="POST" action="procesar_orden_compra.php">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label font-weight-bold">Solicitado por</label>
                                <input type="text" class="form-control bg-light"
                                    value="<?php echo htmlspecialchars($_SESSION['NombreCompleto'] ?? 'Usuario', ENT_QUOTES, 'UTF-8'); ?>"
                                    readonly>

                                <input type="hidden" name="NombreSolicitante"
                                    value="<?php echo htmlspecialchars($_SESSION['NombreCompleto'] ?? 'Usuario', ENT_QUOTES, 'UTF-8'); ?>">
                            </div>


                            <div class="col-md-4">
                                <label class="form-label font-weight-bold">Proveedor</label>
                                <select name="IdProveedor" class="form-select" required>
                                    <option value="" selected disabled>Seleccione proveedor...</option>
                                    <?php
                            // Consulta a tu tabla existente según el diagrama
                            $sqlProv = "SELECT IdProveedor, NombreProveedor FROM proveedor WHERE  Estado = '1'";
                            $resProv = $conexion->query($sqlProv);
                            while($prov = $resProv->fetch_assoc()){
                                echo "<option value='".$prov['IdProveedor']."'>".$prov['NombreProveedor']."</option>";
                            }
                            ?>
                                </select>
                            </div>



                            <div class="col-md-4">
                                <label class="form-label font-weight-bold">Fecha de Pedido</label>
                                <input type="date" name="FechaOrden" class="form-control"
                                    value="<?php echo date('Y-m-d'); ?>" required>
                            </div>


                            <div class="col-md-6">
                                <label class="form-label font-weight-bold">Producto / Activo a comprar</label>
                                <input type="text" name="Producto" class="form-control"
                                    placeholder="Ej: Fuente de Voltaje 24v a 10amp" required>
                            </div>

                            <div class="col-md-2">
                                <label class="form-label font-weight-bold">Cantidad</label>
                                <input type="number" name="Cantidad" id="edit_cantidad" class="form-control" min="1"
                                    value="1" required>
                            </div>

                            <div class="col-md-2">
                                <label class="form-label font-weight-bold">Valor (Estimado)</label>
                                <div class="input-group">
                                    <span class="input-group-text">LPS</span>
                                    <input type="number" step="0.01" name="PrecioUnitario" min="1" value="1"
                                        class="form-control" placeholder="0.00" required>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <label class="form-label font-weight-bold">Condición De Pago</label>
                                <select name="CondicionPago" class="form-select" required>
                                    <option value="" selected disabled>Seleccione...</option>
                                    <option value="Credito">Crédito</option>
                                    <option value="Contado">Contado</option>
                                </select>
                            </div>

                            <div class="col-md-2">
                                <label class="form-label font-weight-bold">Estado</label>
                                <select name="EstadoCompra" id="edit_estado" class="form-select">
                                    <option value="Pendiente">Pendiente</option>
                                    <option value="Aprobado">Aprobado</option>
                                    <option value="Recibido">Recibido</option>
                                    <option value="Cancelado">Cancelado</option>
                                </select>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label font-weight-bold">Notas u Observaciones</label>
                                <textarea name="Notas" class="form-control" rows="2"
                                    placeholder="Detalles de garantía, tiempo de entrega, etc."></textarea>
                            </div>

                            <div class="col-12 text-end mt-4">
                                <hr>
                                <a href="admin_compras.php" class="btn btn-danger me-2">
                                    <i class="fas fa-times"></i> Cancelar
                                </a>
                                <button type="submit" class="btn btn-primary px-5">
                                    <i class="fas fa-check"></i> Confirmar Orden de Compra
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>




        <!--MOSTAR  ORDENES DE COMPRA -->

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                HISTORIAL DE ÓRDENES (PENDIENTES Y ORDENADAS)
            </div>
            <div class="card-body">
                <table id="datatablesSimple">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Producto</th>
                            <th>Proveedor</th>
                            <th>Cantidad</th>
                            <th>Estado</th>
                            <th>Solicitado por</th>
                            <th>Total</th>
                            <th>Acción</th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php
                // Consulta a la tabla correcta de órdenes
               // $sql = "SELECT * FROM ordendecompra ORDER BY Idordendecompra DESC";

               $sql = "SELECT * FROM ordendecompra WHERE Activo = 1     ORDER BY `FechaEmision` DESC;          ";
                $resultado = $conexion->query($sql);

                while ($fila = $resultado->fetch_assoc()) {
                    // Determinar el color del badge según el estado
                    $badgeColor = ($fila['EstadoOrden'] == 'Ordenado') ? 'bg-success' : 'bg-warning text-dark';
                ?>
                        <tr>
                            <td><?php echo $fila["Idordendecompra"]; ?></td>
                            <td><?php echo $fila["Productoacomprar"]; ?></td>
                            <td><?php echo $fila["Proveedor"]; ?></td>
                            <td><?php echo $fila["Cantidad"]; ?></td>
                            <td>
                                <span class="badge <?php echo $badgeColor; ?>">
                                    <?php echo $fila["EstadoOrden"]; ?>
                                </span>
                            </td>
                            <td><?php echo $fila["Solicitado_por"]; ?></td>
                            <td>LPS <?php echo number_format($fila["Precio"] * $fila["Cantidad"], 2); ?></td>

                            <td>
                                <div class="btn-group" role="group">
                                    <a href="ver_detalle_orden.php?id=<?php echo $fila['Idordendecompra']; ?>"
                                        class="btn btn-info btn-sm" title="Ver Detalles">
                                        <i class="fas fa-eye"></i>
                                    </a>


                                    <!--
                                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#modaleditarorden"
                                        data-id="<?php echo $fila['Idordendecompra']; ?>"
                                        data-producto="<?php echo $fila['Productoacomprar']; ?>"
                                        data-cantidad="<?php echo $fila['Cantidad']; ?>"
                                        data-precio="<?php echo $fila['Precio']; ?>"
                                        data-estado="<?php echo $fila['EstadoOrden']; ?>"
                                        data-notas="<?php echo $fila['Descripcion']; ?>" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </button>

-->

                                    <button class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#modaleliminarordencompra"
                                        data-id="<?php echo $fila['Idordendecompra']; ?>" title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>

                                    <!--                               <?php


      // Preparamos un mensaje automático para el proveedor

// 1. Calcular el total para incluirlo en el mensaje
$total_orden = $fila['Precio'] * $fila['Cantidad'];

// 2. Construir un mensaje detallado con saltos de línea
$mensaje = "*DETALLE DE ORDEN DE COMPRA # " . str_pad($fila['Idordendecompra'], 5, "0", STR_PAD_LEFT) . "*\n\n";
$mensaje .= "📦 *Producto:* " . $fila['Productoacomprar'] . "\n";
$mensaje .= "🔢 *Cantidad:* " . $fila['Cantidad'] . "\n";
$mensaje .= "💰 *Precio Unit:* LPS " . number_format($fila['Precio'], 2) . "\n";
$mensaje .= "💵 *Total:* LPS " . number_format($total_orden, 2) . "\n";
$mensaje .= "👤 *Solicitado por:* " . $fila['Solicitado_por'] . "\n";
$mensaje .= "📝 *Notas:* " . ($fila['Descripcion'] ? $fila['Descripcion'] : "N/A");

// 3. Codificar para URL
$url_wa = "https://wa.me/?text=" . urlencode($mensaje);
?>

                                    <a href="<?php echo $url_wa; ?>" target="_blank" class="btn btn-success btn-sm"
                                        title="Enviar Detalle Completo">
                                        <i class="fab fa-whatsapp"></i>
                                    </a>


                                    </php>

-->

                                    <!--boton para export a excel -->.
                                    <a href="#" onclick="exportarExcel()" class="btn btn-outline-success btn-sm"
                                        title="Exportar Todo a Excel">
                                        <i class="fas fa-file-download"></i>
                                    </a>

                                </div>
                            </td>

                        </tr>
                        <?php
                }
                ?>
                    </tbody>
                </table>
            </div>
        </div>


        </main>

        <?php
            include '../INCLUDE/footer.php';
            ?>





        <!--    //code para export to excel -->
        <script>
        function exportarExcel() {
            // 1. Obtener la tabla
            var table = document.getElementById("datatablesSimple");

            // 2. Clonar la tabla para no afectar la vista del usuario
            var clone = table.cloneNode(true);

            // 3. Eliminar la última columna (Acciones) de cada fila en el clon para que no salga en el Excel
            var rows = clone.rows;
            for (var i = 0; i < rows.length; i++) {
                rows[i].deleteCell(-1);
            }

            // 4. Convertir la tabla clonada a libro de Excel
            var wb = XLSX.utils.table_to_book(clone, {
                sheet: "Ordenes de Compra"
            });

            // 5. Generar el archivo y descargarlo
            var wbout = XLSX.write(wb, {
                bookType: 'xlsx',
                type: 'binary'
            });

            function s2ab(s) {
                var buf = new ArrayBuffer(s.length);
                var view = new Uint8Array(buf);
                for (var i = 0; i < s.length; i++) view[i] = s.charCodeAt(i) & 0xFF;
                return buf;
            }

            saveAs(new Blob([s2ab(wbout)], {
                type: "application/octet-stream"
            }), "Historial_Ordenes_INV_LAB.xlsx");
        }
        </script>


        <!--  //librerias para export to excel -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>




        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
            crossorigin="anonymous">
        </script>
        <script src="js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous">
        </script>
        <script src="assets/demo/chart-area-demo.js"></script>
        <script src="assets/demo/chart-bar-demo.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"
            crossorigin="anonymous"></script>
        <script src="js/datatables-simple-demo.js"></script>




        <?php
            include '../MODALES/modal_editar_orden.php';
            ?>

</body>

</html>