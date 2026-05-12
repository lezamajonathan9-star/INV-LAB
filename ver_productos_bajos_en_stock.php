<?php
session_start();
include '../CONEXION/conexion.php';
?>
<?php
include '../MODALES/modal_salir.php';
?>
<?php
include '../MODALES/modal_editar_ingreso.php';
?>
<?php include '../MODALES/modal_eliminar_ingreso.php'; ?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>PRODUCTOS</title>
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
?><div id="layoutSidenav_content"></div>


    <div class="container-fluid px-4">
        <br>
        <br>
        <h1 class="mt-4">Productos Bajos en Stock Ingresados</h1>

        <br>
        <br>

        <div class="card mb-4 shadow">
            <div class="card-header bg-danger text-white">
                <i class="fas fa-exclamation-triangle me-1"></i>
                Stock Ingresados (Bajo Stock)
            </div>
            <div class="card-body">
                <table id="datatablesSimple">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Descripcion</th>
                            <th>Marca</th>
                            <th>Cantidad</th>
                            <th>Acción </th>



                    </thead>

                    <tbody>
                        <?php
                              //  $sql ="SELECT * FROM `ingreso` ";
                                 $sql = "SELECT * FROM `ingreso`
    INNER JOIN proveedor on ingreso.Id_proveedor = proveedor.IdProveedor
INNER JOIN marca on ingreso.Marca  = marca.IdMarca WHERE marca.Estado = 1 and proveedor.Estado=1



                                  and ingreso.Activo = 1 and ingreso.Cantidad < 5";

                               $resultado = $conexion -> query ($sql);

                                    while ($usuarios=$resultado->fetch_assoc()){

                                       ?>
                        <tr>
                            <td><?php echo $usuarios["Nombre"]?></td>
                            <td><?php echo $usuarios["Descripcion"]?> </td>
                            <td><?php echo $usuarios["NombreMarca"]?> </td>
                            <td>
                                <span class="badge bg-danger"><?php echo $usuarios["Cantidad"]?></span>
                            </td>

                            <td class="text-center">
                                <a href="requi.php?id=..." class="btn btn-outline-warning btn-sm">
                                    <i class="fas fa-file-alt"></i> Requisición</a>

                                <a href="../EXPORTAR_EXCEL/exportar_productos_bajos_stock_excel.php?id=<?php echo $usuarios['IdIngreso']; ?>"
                                    class="btn btn-success btn-sm">
                                    <i class="fas fa-file-excel"></i> Excel
                                </a>
                            </td>
                        </tr>

                        <?php
                                    }
                                    ?>
                    </tbody>

                </table>
            </div>
        </div>
    </div>
    </main>

    </div>
    <?php
include '../INCLUDE/footer.php';
?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous">
    </script>
    <script src="js/scripts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous">
    </script>
    <script src="assets/demo/chart-area-demo.js"></script>
    <script src="assets/demo/chart-bar-demo.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"
        crossorigin="anonymous"></script>
    <script src="js/datatables-simple-demo.js"></script>

    <!-- para modal de crud se incluye: en este caso para edit:::-->

    <script>
    const modalEditar = document.getElementById('staticedit');
    modalEditar.addEventListener('show.bs.modal', event => {
        // Botón que activó el modal
        const button = event.relatedTarget;

        // Extraer información de los atributos data-*
        const id = button.getAttribute('data-id');
        const nombre = button.getAttribute('data-nombre');
        const descripcion = button.getAttribute('data-descripcion');
        const marca = button.getAttribute('data-marca');
        const cantidad = button.getAttribute('data-cantidad');
        const proveedor = button.getAttribute('data-proveedor');

        // Actualizar los campos del formulario en el modal
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_nombre').value = nombre;
        document.getElementById('edit_descripcion').value = descripcion;
        document.getElementById('edit_marca').value = marca;
        document.getElementById('edit_cantidad').value = cantidad;
        document.getElementById('edit_proveedor').value = proveedor;

    });

    // <!--para modal de crud se incluye: en este caso para eliminar::: -->

    const modalEliminar = document.getElementById('modalEliminar');
    modalEliminar.addEventListener('show.bs.modal', event => {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');
        const nombre = button.getAttribute('data-nombre');

        // Aquí asignamos los valores a los IDs del modal de arriba
        document.getElementById('delete_id').value = id;
        document.getElementById('delete_nombre').textContent = nombre;



    });
    </script>




</body>

</html>
