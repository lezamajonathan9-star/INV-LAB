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
    <title>MENU</title>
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
        <h1 class="mt-4">Inventario</h1>

        <div class="card mb-4">

            </form>

        </div>

        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">

                <div>
                    <i class=" "></i>
                    Productos Ingresados
                </div>
                <form method="POST" action="inventario.php" class="d-flex align-items-center">
                    <input type="date" name="fecha_inicio" class="form-control form-control-sm me-2"
                        value="<?php echo isset($_POST['fecha_inicio']) ? $_POST['fecha_inicio'] : ''; ?>"
                        title="Fecha Inicio">
                    <input type="date" name="fecha_fin" class="form-control form-control-sm me-2"
                        value="<?php echo isset($_POST['fecha_fin']) ? $_POST['fecha_fin'] : ''; ?>" title="Fecha Fin">
                    <button type="submit" class="btn btn-primary btn-sm me-1">Buscar</button>
                    <a href="inventario.php" class="btn btn-secondary btn-sm">Limpiar</a>
                </form>
            </div>

            <div class="card-body">
                <table id="datatablesSimple">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Marca</th>
                            <th>Cantidad</th>
                            <th>Fecha Creación</th>
                            <th>Proveedor</th>
                        </tr>

                    </thead>

                    <tbody>
                        <?php
    // Definimos la consulta base
    $sql = "SELECT * FROM `ingreso`
    INNER JOIN proveedor on ingreso.Id_proveedor = proveedor.IdProveedor
INNER JOIN marca on ingreso.Marca  = marca.IdMarca WHERE marca.Estado = 1 and proveedor.Estado = 1
and ingreso.Activo = 1 ";



    // Si el usuario envió el formulario con fechas, agregamos el filtro
    if (!empty($_POST['fecha_inicio']) && !empty($_POST['fecha_fin'])) {
        $fecha_inicio = $_POST['fecha_inicio'];
        $fecha_fin = $_POST['fecha_fin'];

        // Filtramos usando el campo FechaIngreso (ajusta el nombre si en tu BD es distinto)
        $sql .= " AND DATE(FechaIngreso) BETWEEN '$fecha_inicio' AND '$fecha_fin'";
    }

    $resultado = $conexion->query($sql);

    if ($resultado->num_rows > 0) {
        while ($usuarios = $resultado->fetch_assoc()) {
    ?>
                        <tr>
                            <td><?php echo $usuarios["Nombre"] ?></td>
                            <td><?php echo $usuarios["Descripcion"] ?></td>
                            <td><?php echo $usuarios["NombreMarca"] ?></td>
                            <td><?php echo $usuarios["Cantidad"] ?></td>
                            <td><?php echo $usuarios["FechaIngreso"] ?></td>
                            <td><?php echo $usuarios["NombreProveedor"] ?></td>

                        </tr>
                        <?php
        }
    } else {
        echo "<tr><td colspan='7' class='text-center'>No se encontraron registros en este rango de fechas.</td></tr>";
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