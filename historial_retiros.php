<?php
session_start();
include '../CONEXION/conexion.php';

// Verificación de sesión según tu login
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../LOGIN/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Historial de Retiros - INV-LAB</title>
    <!-- Importante: Asegúrate de que estas rutas a CSS sean correctas -->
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
                    <h1 class="mt-4">Historial de Retiros</h1>

                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-table me-1"></i>
                            Registros de Salidas por Usuario
                        </div>
                        <div class="card-body">
                            <table id="datatablesSimple" class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Usuario</th>
                                        <th>Producto</th>
                                        <th>Cant. Retirada</th>
                                        <th>Cant. Devuelta</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT r.FechaRetiro, u.NombreCompleto, i.Nombre,
                                                   r.CantidadRetirada, r.CantidadDevuelta
                                            FROM retiros r
                                            INNER JOIN usuarios u ON r.IdUsuario = u.IdUsuario
                                            INNER JOIN ingreso i ON r.IdIngreso = i.IdIngreso
                                            ORDER BY r.FechaRetiro DESC";

                                    $resultado = $conexion->query($sql);

                                    while ($row = $resultado->fetch_assoc()) {
                                        $pendiente = $row['CantidadRetirada'] - $row['CantidadDevuelta'];
                                        $colorEstado = ($pendiente == 0) ? "badge bg-success" : "badge bg-warning text-dark";
                                        $textoEstado = ($pendiente == 0) ? "Completado" : "Pendiente ($pendiente)";
                                    ?>
                                    <tr>
                                        <td><?php echo $row['FechaRetiro']; ?></td>
                                        <td><?php echo $row['NombreCompleto']; ?></td>
                                        <td><?php echo $row['Nombre']; ?></td>
                                        <td><?php echo $row['CantidadRetirada']; ?></td>
                                        <td><?php echo $row['CantidadDevuelta']; ?></td>
                                        <td><span class="<?php echo $colorEstado; ?>"><?php echo $textoEstado; ?></span>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
            <?php include '../INCLUDE/footer.php'; ?>
        </div>
    </div>

    <!-- Scripts necesarios para el diseño y la tabla interactiva -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous">
    </script>
    <script src="js/scripts.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"
        crossorigin="anonymous"></script>
    <script src="js/datatables-simple-demo.js"></script>
</body>

</html>