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

        <?php if ($_SESSION['rol']=='Administrador') { ?>
        <h1 class="mt-4">Gestión de Ingreso Producto</h1>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-plus me-1"></i> Ingresar Nuevo Producto
            </div>
            <div class="card-body">
                <form method="POST" action="procesar_ingreso.php">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Producto</label>
                            <input type="text" name="nombre" class="form-control" placeholder="" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Descripción</label>
                            <input type="text" name="descripcion" class="form-control" placeholder="" required>

                        </div>





                        <div class="col-md-4">
                            <label class="form-label font-weight-bold">Marca</label>
                            <select name="marca" class="form-select" required>
                                <option value="" selected disabled>Seleccione marca...</option>
                                <?php
                            // Consulta a tu tabla existente según el diagrama
                            $sqlProv = "SELECT  IdMarca,NombreMarca FROM marca WHERE  Estado = '1'";
                            $resProv = $conexion->query($sqlProv);
                            while($prov = $resProv->fetch_assoc()){
                                echo "<option value='".$prov['IdMarca']."'>".$prov['NombreMarca']."</option>";
                            }
                            ?>
                            </select>
                        </div>


                        <div class="col-md-2">
                            <label class="form-label">Cantidad</label>
                            <input type="number" name="cantidad" class="form-control" min="1" value="" required>
                        </div>


                        <div class="col-md-2">
                            <label class="form-label font-weight-bold">Proveedor</label>
                            <select name="proveedor" class="form-select" required>
                                <option value="" selected disabled>Seleccione proveedor...</option>
                                <?php
                            // Consulta a tu tabla existente según el diagrama
                            $sqlProv = "SELECT  IdProveedor,NombreProveedor FROM proveedor WHERE Estado = '1'";
                            $resProv = $conexion->query($sqlProv);
                            while($prov = $resProv->fetch_assoc()){
                                echo "<option value='".$prov['IdProveedor']."'>".$prov['NombreProveedor']."</option>";
                            }
                            ?>
                            </select>
                        </div>



                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-success w-100">Guardar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <?php } ?>
        <br>
        <br>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Registro de Productos Ingresados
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

                            <th>Acción</th>

                    </thead>

                    <tbody>
                        <?php
                              //  $sql ="SELECT * FROM `ingreso` ";
                                $sql ="SELECT I.IdIngreso,I.Nombre,I.Cantidad, I.FechaIngreso,I.Marca, M.NombreMarca, I.Id_proveedor,M.IdMarca,I.Descripcion,
                                                P.NombreProveedor from ingreso I
                                        inner join marca M
                                        ON I.Marca = M.IdMarca
                                        inner join proveedor P
                                        on I.Id_proveedor = P.IdProveedor
                                        WHERE I.Activo=1 and M.Estado=1 and P.Estado=1";

                                    $resultado = $conexion -> query ($sql);

                                    while ($usuarios=$resultado->fetch_assoc()){

                                       ?>
                        <tr>
                            <td><?php echo $usuarios["Nombre"]?></td>
                            <td> <?php echo $usuarios["Descripcion"]?> </td>
                            <td> <?php echo $usuarios["NombreMarca"]?> </td>
                            <td> <?php echo $usuarios["Cantidad"]?> </td>
                            <td> <?php echo $usuarios["FechaIngreso"]?> </td>
                            <td> <?php echo $usuarios["NombreProveedor"]?> </td>
                            <td>

                                <?php if ($_SESSION['rol']=='Administrador') { ?>
                                <a type="button" class="btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#staticedit" data-id="<?php echo $usuarios['IdIngreso']; ?>"
                                    data-nombre="<?php echo $usuarios['Nombre']; ?>"
                                    data-descripcion="<?php echo $usuarios['Descripcion']; ?>"
                                    data-marca="<?php echo $usuarios['NombreMarca']; ?>"
                                    data-idmarca="<?php echo $usuarios['IdMarca']; ?>"
                                    data-cantidad="<?php echo $usuarios['Cantidad']; ?>"
                                    data-proveedor="<?php echo $usuarios['Id_proveedor']; ?>">
                                    Editar
                                </a>
                                <?php } ?>

                                <?php if ($_SESSION['rol']=='Administrador') { ?>
                                <a type="button" class="btn btn-danger" data-bs-toggle="modal"
                                    data-bs-target="#modalEliminar" data-id="<?php echo $usuarios['IdIngreso']; ?>"
                                    data-nombre="<?php echo $usuarios['Nombre']; ?>">
                                    Eliminar
                                </a>
                                <?php } ?>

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
        const marca = button.getAttribute('data-idmarca');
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


        //msjs

    });
    </script>




</body>

</html>