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
include '../MODALES/modal_editar_proveedor.php';
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>ADMIN PROVEEDORES</title>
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

        <?php if ($_SESSION['rol']=='Administrador') { ?>
        <h1 class="mt-4"> Ingreso de Proveedor</h1>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-plus me-1"></i> Ingresar Proveedor
            </div>
            <div class="card-body">
                <form method="POST" action="procesar_ingreso_proveedor.php">
                    <div class="row g-3">

                        <div class="col-md-4">
                            <label class="form-label">Nombre</label>
                            <input type="text" name="NombreProveedor" class="form-control" placeholder="" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Teléfono</label>
                            <input type="number" name="NumeroProveedor" class="form-control" placeholder="" required>
                        </div>

                        <select name="EstadoProveedor" class="form-select" required>
                            <option value="1">Activo</option>
                            <option value="0">Inactivo</option>
                        </select>

                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-success w-100">Guardar</button>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" href="admin_usuarios.php"
                                class="btn btn-success w-100">Cancelar</button>
                        </div>

                    </div>
                </form>
            </div>
        </div>
        <?php } ?>

        <main>
            <div class="container-fluid px-4">
                <h1 class="mt-4">Registro y Administración de Proveedores</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">.</li>
                </ol>

                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-table me-1"></i>
                        Usuarios Registrados
                    </div>
                    <div class="card-body">
                        <table id="datatablesSimple">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Teléfono</th>
                                    <th>Estado</th>
                                    <th>Fecha Creación</th>

                                    <th>Acción</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php
                                 $sql ="SELECT * FROM proveedor WHERE Estado = 1 ORDER BY IdProveedor DESC ";
                                    $resultado = $conexion -> query ($sql);

                                    while ($usuarios=$resultado->fetch_assoc()){

                                       ?>

                                <tr>
                                    <td>

                                        <?php echo $usuarios["NombreProveedor"]?></td>
                                    <td> <?php echo $usuarios["NumeroTelefono"]?> </td>

                                    <td>
                                        <?php
    if ($usuarios["Estado"] == 1) {
        echo '<span class="badge bg-success">Activo</span>';
    } else {
        echo '<span class="badge bg-danger">Inactivo</span>';
    }
    ?>
                                    </td>
                                    <td> <?php echo $usuarios["FechaCreacion"]?> </td>


                                    <!--  -->
                                    <td>

                                        <a type="button" class="btn btn-warning" data-bs-toggle="modal"
                                            data-bs-target="#editarproveedor"
                                            data-id="<?php echo $usuarios['IdProveedor']; ?>"
                                            data-nombre="<?php echo htmlspecialchars($usuarios['NombreProveedor']); ?>"
                                            data-tel="<?php echo $usuarios['NumeroTelefono']; ?>"
                                            data-estado="<?php echo $usuarios['Estado']; ?>"> Editar
                                        </a>
                                        <!--
                                        <a type="button" class="btn btn-primary" data-bs-toggle="modal"
                                            href="#editarproveedor" data-id="<?php echo $usuarios['IdProveedor']; ?>"
                                            data-nombre="<?php echo $usuarios['NombreProveedor']; ?>"
                                            data-tel="<?php echo $usuarios['NumeroTelefono']; ?>"
                                            data-estado="<?php echo $usuarios['Estado']; ?>">
                                            Editar
                                        </a>





                                        <a type="button" class="btn btn-primary" data-bs-toggle="modal"
                                            href="#staticBackdrop">Eliminar</a>
-->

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