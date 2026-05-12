<?php
session_start();
include '../CONEXION/conexion.php';

// Modales necesarios para mantener la funcionalidad de la plantilla
include '../MODALES/modal_salir.php';
include '../MODALES/modal_opciones.php';
// Puedes incluir otros modales si los necesitas en esta vista
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>INGRESOS DE HOY - INV LAB</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>

<body class="sb-nav-fixed">

    <?php include '../INCLUDE/menusuperior.php'; ?>

    <div id="layoutSidenav">
        <?php include '../INCLUDE/barralateralizquierda.php'; ?>

        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <br>
                    <h1 class="mt-4">Ingresos Registrados Hoy</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="Dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active"><?php echo date("d/m/Y"); ?></li>
                    </ol>

                    <div class="card mb-4">
                        <div class="card-header bg-info text-white">
                            <i class="fas fa-truck-loading me-1"></i>
                            Listado de productos ingresados el día de hoy
                        </div>
                        <div class="card-body">
                            <table id="datatablesSimple">
                                <thead>
                                    <tr>
                                        <th>Nombre Producto</th>
                                        <th>Descripción</th>
                                        <!-- <th>Marca</th> -->
                                        <th>Cantidad</th>
                                        <th>Hora de Ingreso</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Consulta filtrada estrictamente por la fecha actual usando CURDATE()
                                    $sql = "SELECT * FROM `ingreso` WHERE DATE(FechaIngreso) = CURDATE() AND Activo = 1 ORDER BY FechaIngreso DESC";
                                    $resultado = $conexion->query($sql);

                                    while ($ingreso = $resultado->fetch_assoc()) {
                                    ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($ingreso["Nombre"]); ?></td>
                                        <td><?php echo htmlspecialchars($ingreso["Descripcion"]); ?></td>
                                        <!--  <td><?php echo htmlspecialchars($ingreso["Marca"]); ?></td> -->
                                        <td>
                                            <span class="badge bg-primary text-white">
                                                <?php echo $ingreso["Cantidad"]; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <i class="far fa-clock me-1"></i>
                                            <?php echo date("H:i:s", strtotime($ingreso["FechaIngreso"])); ?>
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

            <?php include '../INCLUDE/footer.php'; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous">
    </script>
    <script src="js/scripts.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"
        crossorigin="anonymous"></script>
    <script src="js/datatables-simple-demo.js"></script>
</body>

</html>
