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
    <title>AYUDA</title>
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


        <h1 class="mt-4"><i class="fas fa-question-circle"></i> Centro de Ayuda e Instrucciones</h1>
        <p class="text-muted">Guía rápida para la gestión del sistema de inventario y activos.</p>

        <div class="row">
            <!--
            <div class="col-xl-6">
                <div class="card mb-4 border-left-primary shadow">
                    <div class="card-header bg-light font-weight-bold">
                        <i class="fas fa-network-wired me-1"></i> 1. Conexión y Acceso
                    </div>
                    <div class="card-body">
                        <h6><strong>¿Cómo ingresar al sistema?</strong></h6>
                        <p>Utilice sus credenciales asignadas en la pantalla de inicio. El sistema utiliza una base de
                            datos centralizada <code></code>.</p>
                        <ul>
                            <li><strong>Servidor:</strong> <code></code> .</li>
                            <li><strong>Base de Datos:</strong> </li>
                            <li><strong>Sesión:</strong> </li>
                        </ul>
                    </div>
                </div>

                <div class="card mb-4 border-left-success shadow">
                    <div class="card-header bg-light font-weight-bold">
                        <i class="fas fa-users me-1"></i> 2. Ingresar Nuevos Usuarios
                    </div>
                    <div class="card-body">
                        <ol>
                            <li>Vaya al módulo <strong>Admin Usuarios</strong>.</li>
                            <li>Complete el <strong>Nombre Completo</strong>, <strong>Usuario</strong> y cree una
                                <strong>Contraseña</strong> segura.
                            </li>
                            <li>Seleccione el <strong>Rol</strong> (Administrador o Usuario) y el
                                <strong>Estado</strong> (Activo/Inactivo) desde los menús desplegables.
                            </li>
                            <li>Haga clic en <strong>Guardar</strong> para registrar los cambios <code></code>.</li>
                        </ol>
                    </div>
                </div>
            </div>

            <div class="col-xl-6">
                <div class="card mb-4 border-left-warning shadow">
                    <div class="card-header bg-light font-weight-bold">
                        <i class="fas fa-clipboard-list me-1"></i> 3. Hacer una Requisición
                    </div>
                    <div class="card-body">
                        <p>La requisición es una solicitud interna de materiales.</p>
                        <ul>
                            <li><strong>Paso 1:</strong> Ingrese al módulo de Requisiciones.</li>
                            <li><strong>Paso 2:


                                    <br>
                    </div>
                </div>
            </div>


            <div class="col-xl-6">
                <div class="card mb-4 border-left-warning shadow">
                    <div class="card-header bg-light font-weight-bold">
                        <i class="fas fa-clipboard-list me-1"></i> 3. Hacer una Requisición
                    </div>
                    <div class="card-body">
                        <p>La requisición es una solicitud interna de materiales.</p>
                        <ul>
                            <li><strong>Paso 1:</strong> Ingrese al módulo de Requisiciones.</li>
                            <li><strong>Paso 2:


                                    <br>
                    </div>
                </div>
            </div>

-->
            <div class="col-xl-6">
                <div class="card mb-4 border-left-info shadow">
                    <div class="card-header bg-light font-weight-bold">
                        <i class="fas fa-video me-1"></i> Tutorial: Crear Usuario (CTRL U)
                    </div>
                    <div class="card-body text-center">
                        <video width="100%" height="auto" controls class="rounded shadow-sm">
                            <source src="../VIDEO_TUTORIALES/crear_usuario.mp4" type="video/mp4">
                            Tu navegador no soporta videos.
                        </video>

                        <p class="mt-2 small text-muted">Aprende a crear un Usuario con CTRL U
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-xl-6">
                <div class="card mb-4 border-left-info shadow">
                    <div class="card-header bg-light font-weight-bold">
                        <i class="fas fa-video me-1"></i> Tutorial: Crear Orden de Trabajo (CTRL O)
                    </div>
                    <div class="card-body text-center">
                        <video width="100%" height="auto" controls class="rounded shadow-sm">
                            <source src="../VIDEO_TUTORIALES/ordendecompra.mp4" type="video/mp4">
                            Tu navegador no soporta videos.
                        </video>

                        <p class="mt-2 small text-muted">Aprende a registrar una Orden de trabajo con CTRL O
                        </p>
                    </div>
                </div>
            </div>



            <div class="col-xl-6">
                <div class="card mb-4 border-left-info shadow">
                    <div class="card-header bg-light font-weight-bold">
                        <i class="fas fa-video me-1"></i> Tutorial: Crear Marca (CTRL M)
                    </div>
                    <div class="card-body text-center">
                        <video width="100%" height="auto" controls class="rounded shadow-sm">
                            <source src="../VIDEO_TUTORIALES/admin marca.mp4" type="video/mp4">
                            Tu navegador no soporta videos.
                        </video>

                        <p class="mt-2 small text-muted">Aprende a registrar una Marca con CTRL M
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-xl-6">
                <div class="card mb-4 border-left-info shadow">
                    <div class="card-header bg-light font-weight-bold">
                        <i class="fas fa-video me-1"></i> Tutorial: Crear Proveedor (CTRL P)
                    </div>
                    <div class="card-body text-center">
                        <video width="100%" height="auto" controls class="rounded shadow-sm">
                            <source src="../VIDEO_TUTORIALES/admin prove.mp4" type="video/mp4">
                            Tu navegador no soporta videos.
                        </video>

                        <p class="mt-2 small text-muted">Aprende a registrar un Proveedorcon CTRL P
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-xl-6">
                <div class="card mb-4 border-left-info shadow">
                    <div class="card-header bg-light font-weight-bold">
                        <i class="fas fa-video me-1"></i> Tutorial: Crear Nuevo Ingreso (CTRL I)
                    </div>
                    <div class="card-body text-center">
                        <video width="100%" height="auto" controls class="rounded shadow-sm">
                            <source src="../VIDEO_TUTORIALES/ingreso_producto.mp4" type="video/mp4">
                            Tu navegador no soporta videos.
                        </video>

                        <p class="mt-2 small text-muted">Aprende a registrar un Producto CTRL I
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-xl-6">
                <div class="card mb-4 border-left-info shadow">
                    <div class="card-header bg-light font-weight-bold">
                        <i class="fas fa-video me-1"></i> Tutorial: Crear Nuevo Requisiscion (CTRL R)
                    </div>
                    <div class="card-body text-center">
                        <video width="100%" height="auto" controls class="rounded shadow-sm">
                            <source src="../VIDEO_TUTORIALES/requi.mp4" type="video/mp4">
                            Tu navegador no soporta videos.
                        </video>

                        <p class="mt-2 small text-muted">Aprende a registrar un Producto CTRL R
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-xl-6">
                <div class="card mb-4 border-left-info shadow">
                    <div class="card-header bg-light font-weight-bold">
                        <i class="fas fa-video me-1"></i> Tutorial: Crear Retiro y Devoliucion (CTRL R)
                    </div>
                    <div class="card-body text-center">
                        <video width="100%" height="auto" controls class="rounded shadow-sm">
                            <source src="../VIDEO_TUTORIALES/retiro_devolucion.mp4" type="video/mp4">
                            Tu navegador no soporta videos.
                        </video>

                        <p class="mt-2 small text-muted">Retiro = CTRL DEVOLUCION = CTRL
                        </p>
                    </div>
                </div>
            </div>


            <div class="col-xl-6">
                <div class="card mb-4 border-left-info shadow">
                    <div class="card-header bg-light font-weight-bold">
                        <i class="fas fa-video me-1"></i> Tutorial: Cambiar Foto y Cambiar Contrsaeña (CTRL )
                    </div>
                    <div class="card-body text-center">
                        <video width="100%" height="auto" controls class="rounded shadow-sm">
                            <source src="../VIDEO_TUTORIALES/cambiarfotocontraseña.mp4" type="video/mp4">
                            Tu navegador no soporta videos.
                        </video>

                        <p class="mt-2 small text-muted">Aprende a Ver tu Informacion, cambiar foto de perfil y Cambiar
                            Contraseña.
                        </p>
                    </div>
                </div>
            </div>


            <div class="col-xl-6">
                <div class="card mb-4 border-left-info shadow">
                    <div class="card-header bg-light font-weight-bold">
                        <i class="fas fa-video me-1"></i> Tutorial: Generar Reportes (CTRL )
                    </div>
                    <div class="card-body text-center">
                        <video width="100%" height="auto" controls class="rounded shadow-sm">
                            <source src="../VIDEO_TUTORIALES/generar reportes.mp4" type="video/mp4">
                            Tu navegador no soporta videos.
                        </video>

                        <p class="mt-2 small text-muted">Aprende agenerar Reportes.
                        </p>
                    </div>
                </div>
            </div>



            <div class="col-xl-6">
                <div class="card mb-4 border-left-info shadow">
                    <div class="card-header bg-light font-weight-bold">
                        <i class="fas fa-video me-1"></i> Tutorial: Ver Tablero (CTRL )
                    </div>
                    <div class="card-body text-center">
                        <video width="100%" height="auto" controls class="rounded shadow-sm">
                            <source src="../VIDEO_TUTORIALES/dashboard.mp4" type="video/mp4">
                            Tu navegador no soporta videos.
                        </video>

                        <p class="mt-2 small text-muted">Aprende Identificar el Tablero.
                        </p>
                    </div>
                </div>
            </div>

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


            <br>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>




</body>

</html>
