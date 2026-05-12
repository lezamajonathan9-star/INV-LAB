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
include '../MODALES/modal_editar_marca.php';
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title> USUARIOS</title>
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
        <br>

        <main>
            <div class="container-fluid px-4">
                <h1 class="mt-4">Usuarios Ingresados</h1>
                <ol class="breadcrumb mb-4">



                    <li class="breadcrumb-item active"> </li>
                </ol>



                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <i class="fas fa-user me-1"></i>



                    </div>
                    <div class="card-body">

                        <table id="datatablesSimple">

                            <thead>
                                <tr>
                                    <th>Nombre Completo</th>
                                    <th>Nombre de Usuario</th>
                                    <th>Rol</th>
                                    <th>Accion</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php
                                 $sql ="SELECT * FROM `usuarios` WHERE Activo=1";
                                    $resultado = $conexion -> query ($sql);

                                    while ($usuarios=$resultado->fetch_assoc()){
                                        if ($usuarios["Activo"]==1) {
                                            $estadoUsuario='Activo';
                                        } else {
                                            $estadoUsuario='Inactivo';
                                        }


                                       ?>




                                <tr>
                                    <td>

                                        <?php echo $usuarios["NombreCompleto"]?></td>
                                    <td> <?php echo $usuarios["Usuario"]?> </td>

                                    <td> <?php echo $usuarios["Rol"]?> </td>


                                    <td>
                                        <?php if ($_SESSION['rol']=='Administrador') { ?>

                                        <a class="btn btn-light btn-sm text-primary font-weight-bold"
                                            href="admin_usuarios.php">
                                            <i class="fas fa-plus-circle"></i> Crear Usuario nuevo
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
        <?php
include '../INCLUDE/footer.php';
?>
    </div>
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
