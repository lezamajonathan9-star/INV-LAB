<?php
session_start();
include '../CONEXION/conexion.php';
include '../MODALES/modal_mis_datos.php';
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

<?php include '../MODALES/modal_eliminar_usuario.php'; ?>

<?php include '../MODALES/modal_ver_info.php'; ?>

<?php include '../MODALES/modal_resetpass.php'; ?>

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
?><div id="layoutSidenav_content"></div>



    <div class="container-fluid px-4">
        <br>
        <br>
        <br>


        <h1 class="mt-4"> Ingreso de Usuario</h1>



        <div class="card mb-4 shadow">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-plus me-1"></i> Crear Nuevo Usuario
            </div>
            <div class="card-body">
                <form id="registerForm" method="POST" action="procesar_ingreso_admin.php">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="txtNombre" class="form-label">Nombre Completo</label>
                            <input type="text" class="form-control" id="txtNombre" name="NombreCompleto" placeholder=""
                                required>
                        </div>


                        <div class="col-md-6 mb-3">
                            <label class="form-label">Rol</label>
                            <select name="Rol" class="form-select" required>


                                <option value="Administrador">Administrador</option>
                                <option value="Usuario">Usuario</option>
                            </select>
                        </div>



                        <div class="col-md-6 mb-3">
                            <label for="txtUsuario" class="form-label">Usuario (Username)</label>
                            <div class="input-group">
                                <span class="input-group-text">@</span>
                                <input type="text" class="form-control" id="txtUsuario" name="Usuario" required>
                            </div>
                        </div>
                        <!--
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha</label>
                            <input type="Date" name="FechaCreacion" class="form-control"
                                value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
-->


                    </div>



                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="txtContrasena" class="form-label">Contraseña</label>
                            <input type="password" class="form-control" id="txtContrasena" name="contrasena" required>
                        </div>


                        <div class="col-md-6 mb-3">
                            <label class="form-label">Estado</label>
                            <select name="Activo" class="form-select" required>

                                <option value="1">Activo</option>
                                <option value="0">Inactivo</option>
                            </select>
                        </div>


                    </div>

                    <div id="lblMensajeRegistro" class="mt-2">
                        <?php if(isset($mensaje)) echo "<div class='alert alert-info'>$mensaje</div>"; ?>
                    </div>

                    <div class="mt-4 text-end">
                        <button type="reset" class="btn btn-secondary me-2">Limpiar</button>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-2"></i>Registrar Usuario
                        </button>
                    </div>
                </form>
            </div>
        </div>


        <main>
            <div class="container-fluid px-4">
                <h1 class="mt-4">Registro y Administracion de Usuarios</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">.</li>
                </ol>

                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <i class="fas fa-table me-1"></i>
                        Usuarios Registrados
                    </div>
                    <div class="card-body">
                        <table id="datatablesSimple">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Usuario</th>

                                    <th>Rol</th>
                                    <th>Fecha Creación</th>
                                    <th>Estado</th>
                                    <th>Acción</th>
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
                                    <td> <?php echo $usuarios["FechaCreacion"]?> </td>
                                    <td> <?php echo $estadoUsuario?> </td>
                                    <td>

                                        <a type="button" class="btn btn-warning" data-bs-toggle="modal"
                                            data-bs-target="#editarusuario"
                                            data-id="<?php echo $usuarios['IdUsuario']; ?>"
                                            data-nombre="<?php echo htmlspecialchars($usuarios['NombreCompleto']); ?>"
                                            data-usuario="<?php echo htmlspecialchars($usuarios['Usuario']); ?>"
                                            data-rol="<?php echo $usuarios['Rol']; ?>"
                                            data-estado="<?php echo $usuarios['Activo']; ?>">
                                            <i class="fas fa-edit"></i>
                                        </a>



                                        <a type="button" class="btn btn-primary" data-bs-toggle="modal"
                                            data-bs-target="#modalVerInfo"
                                            data-id="<?php echo $usuarios['IdUsuario']; ?>"
                                            data-nombre="<?php echo htmlspecialchars($usuarios['NombreCompleto']); ?>"
                                            data-usuario="<?php echo htmlspecialchars($usuarios['Usuario']); ?>"
                                            data-rol="<?php echo $usuarios['Rol']; ?>"
                                            data-fecha="<?php echo $usuarios['FechaCreacion']; ?>"
                                            data-foto="<?php echo !empty($usuarios['FotoPerfil']) ? $usuarios['FotoPerfil'] : 'default.png'; ?>">
                                            <i class="fas fa-info"></i>
                                        </a>


                                        <a type="button" class="btn btn-danger" data-bs-toggle="modal"
                                            data-bs-target="#modalEliminarUsuario"
                                            data-id="<?php echo $usuarios['IdUsuario']; ?>"
                                            data-nombre="<?php echo htmlspecialchars($usuarios['NombreCompleto']); ?>">
                                            <i class="fas fa-trash"></i>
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

        <?php
include '../INCLUDE/Footer.php';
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