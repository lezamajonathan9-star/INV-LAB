<?php
session_start();
include '../CONEXION/conexion.php';
include '../MODALES/modal_salir.php';
include '../MODALES/modal_opciones.php';
include '../MODALES/modal_editar_usuario.php';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Términos , CondicioneS Y Acerca de - INV LAB</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <style>
    .policy-section {
        margin-bottom: 1.5rem;
    }

    .policy-title {
        color: #212529;
        font-weight: bold;
        border-bottom: 2px solid #dee2e6;
        padding-bottom: 5px;
        margin-bottom: 10px;
    }
    </style>
</head>

<body class="sb-nav-fixed">

    <?php include '../INCLUDE/menusuperior.php'; ?>
    <?php include '../INCLUDE/barralateralizquierda.php'; ?>
    <?php include '../MODALES/modal_resetpass.php'; ?>

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">
                <h1 class="mt-4">Términos y Condiciones</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="Dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Políticas de INV LAB</li>
                </ol>

                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-file-contract me-1"></i>
                        Condiciones de Uso del Sistema Informático INV LAB
                    </div>
                    <div class="card-body">

                        <section class="policy-section">
                            <h5 class="policy-title">1. Aceptación de los Términos</h5>
                            <p>Al acceder y utilizar el sistema <strong>Inv Lab</strong>, el usuario acepta cumplir y
                                estar sujeto a los siguientes términos y condiciones. Este sistema es para uso exclusivo
                                de gestión de inventarios de laboratorio.</p>
                        </section>

                        <section class="policy-section">
                            <h5 class="policy-title">2. Seguridad y Acceso</h5>
                            <p>El usuario es responsable de la confidencialidad de sus credenciales. Queda prohibido el
                                uso de cuentas ajenas o la facilitación de acceso a personal no autorizado.</p>
                            <ul>
                                <li>El acceso es monitoreado por motivos de seguridad.</li>
                                <li>Las contraseñas deben ser actualizadas periódicamente mediante el módulo
                                    correspondiente.</li>
                            </ul>
                        </section>

                        <section class="policy-section">
                            <h5 class="policy-title">3. Propiedad de los Datos</h5>
                            <p>Toda la información registrada en <strong>Inv-Lab</strong> (insumos, reactivos, equipos)
                                es propiedad de la institución. El sistema actúa como herramienta de control y no se
                                hace responsable por el mal uso de la información física derivada de errores de captura.
                            </p>
                        </section>

                        <section class="policy-section">
                            <h5 class="policy-title">4. Restricciones de Uso</h5>
                            <p>Se prohíbe estrictamente:</p>
                            <ul class="text-danger">
                                <li>Intentar realizar ingeniería inversa sobre el software.</li>
                                <li>Alterar registros históricos de inventario de forma malintencionada.</li>
                                <li>Cargar archivos que contengan virus o software dañino.</li>
                            </ul>
                        </section>

                        <section class="policy-section">
                            <h5 class="policy-title">5. Soporte y Actualizaciones</h5>
                            <p>El administrador del sistema se reserva el derecho de realizar mantenimientos
                                programados, los cuales serán notificados con antelación. Para reportar fallos, utilice
                                el canal de soporte técnico oficial.</p>
                        </section>

                        <hr>
                        <div class="alert alert-secondary text-center">
                            <small>Última actualización: Abril 2026 | Versión del Sistema: 1.0.0</small>
                        </div>

                    </div>
                </div>
            </div>
        </main>

        <?php include '../INCLUDE/footer.php'; ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous">
    </script>
    <script src="js/scripts.js"></script>
</body>

</html>