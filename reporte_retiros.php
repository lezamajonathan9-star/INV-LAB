<?php
session_start();
include '../CONEXION/conexion.php';
// Incluimos los modales de sesión
include '../MODALES/modal_salir.php';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <title>Reporte de Demandas - INV LAB</title>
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
                    <h1 class="mt-4">Análisis de Salidas</h1>
                    <br>

                    <?php
                    $sql_reporte = "SELECT Nombre, Total_Salidas as total
                                    FROM ingreso
                                    WHERE Activo = 1
                                    ORDER BY Total_Salidas DESC
                                    LIMIT 5";
                    $resultado = $conexion->query($sql_reporte);
                    ?>

                    <div class="card mb-4 shadow">
                        <div class="card-header bg-danger text-white">
                            <i class="fas fa-chart-line me-1"></i> Productos más demandados
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Producto</th>
                                        <th>Unidades Totales Retiradas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($row = $resultado->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['Nombre']); ?></td>
                                        <td><span class="badge bg-danger"><?php echo $row['total']; ?> retirados</span>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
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
</body>

</html>
