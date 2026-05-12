<?php
session_start();
include '../CONEXION/conexion.php';

// Verificación de sesión según tu login
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../LOGIN/login.php");
    exit();
}

include '../MODALES/modal_salir.php';
include '../MODALES/modalDevolver.php';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Devolución - INV-LAB</title>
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
                    <h1 class="mt-4">Devolución de Producto/Activos</h1>
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-table me-1"></i> Mis Retiros Pendientes
                        </div>
                        <div class="card-body">
                            <table id="datatablesSimple">
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Marca</th>
                                        <th>Cantidad Pendiente</th>
                                        <th>Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $id_actual = $_SESSION['id_usuario'];
                                    // Consulta para mostrar solo lo que el usuario logueado debe[cite: 1, 4]
                                    $sql = "SELECT r.IdRetiro, r.IdIngreso, i.Nombre, m.NombreMarca,
                                                   (r.CantidadRetirada - r.CantidadDevuelta) AS Saldo
                                            FROM retiros r
                                            INNER JOIN ingreso i ON r.IdIngreso = i.IdIngreso
                                            INNER JOIN marca m ON i.Marca = m.IdMarca
                                            WHERE r.IdUsuario = $id_actual
                                            AND (r.CantidadRetirada - r.CantidadDevuelta) > 0";

                                    $resultado = $conexion->query($sql);

                                    // Bucle para llenar la tabla
                                    while ($datos = $resultado->fetch_assoc()) {
                                    ?>
                                    <tr>
                                        <td><?php echo $datos["Nombre"]; ?></td>
                                        <td><?php echo $datos["NombreMarca"]; ?></td>
                                        <td><?php echo $datos["Saldo"]; ?></td>
                                        <td>
                                            <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#modalDevolver"
                                                data-idretiro="<?php echo $datos['IdRetiro']; ?>"
                                                data-idingreso="<?php echo $datos['IdIngreso']; ?>"
                                                data-nombre="<?php echo $datos['Nombre']; ?>"
                                                data-max="<?php echo $datos['Saldo']; ?>">
                                                <i class="fas fa-undo"></i> Devolución
                                            </button>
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

    <!-- Scripts de Bootstrap y Tablas -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/scripts.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
    <script src="js/datatables-simple-demo.js"></script>

    <script>
    // Script para cargar datos en el modal de devolución
    const modalDevolver = document.getElementById('modalDevolver');
    if (modalDevolver) {
        modalDevolver.addEventListener('show.bs.modal', event => {
            const button = event.relatedTarget;
            // Captura de datos desde los atributos data- del botón
            const idRetiro = button.getAttribute('data-idretiro');
            const idIngreso = button.getAttribute('data-idingreso');
            const nombre = button.getAttribute('data-nombre');
            const max = button.getAttribute('data-max');

            // Asignación a los inputs del modal (asegúrate que los IDs coincidan en modalDevolver.php)
            document.getElementById('id_retiro_modal').value = idRetiro;
            document.getElementById('id_ingreso_modal').value = idIngreso;
            document.getElementById('nombre_prod_modal').textContent = nombre;
            document.getElementById('cant_max_modal').textContent = max;
            document.getElementById('input_devolver').max = max;
        });
    }
    </script>
</body>

</html>
