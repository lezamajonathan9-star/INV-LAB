<div class="col-xl-3 col-md-6 mb-4">

    <div class="card border-left-primary shadow h-100 py-2">


        <div class="card-body">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                        Productos Ingresados</div>

                    <div class="h5 mb-0 font-weight-bold text-gray-800">18</div>
                </div>
                <div class="col-auto">
                    <i class="fas fa-calendar fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>


        <a href="inventario.php"
            class="card-footer text-primary btn-block d-flex align-items-center justify-content-between small"
            style="text-decoration: none; background: rgba(0,0,0,0.03);">
            Ver más info
            <i class="fas fa-arrow-circle-right"></i>
        </a>

    </div>

</div>




























<div class="col-xl-3 col-md-6 mb-4">
    <div class="card border-left-info shadow h-100 py-2">
        <div class="card-body">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                        Ordenes de Compra Pendientes
                    </div>
                    <div class="row no-gutters align-items-center">
                        <div class="col-auto">
                            <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">
                                <?php echo $total_ordenes; ?>
                            </div>
                        </div>
                        <div class="col">
                            <div class="progress progress-sm mr-2">
                                <?php
                                    // Ejemplo: la barra llega al 100% si hay 10 o más órdenes
                                    $progreso_ordenes = min(($total_ordenes / 10) * 100, 100);
                                ?>
                                <div class="progress-bar bg-info" role="progressbar"
                                    style="width: <?php echo $progreso_ordenes; ?>%"
                                    aria-valuenow="<?php echo $total_ordenes; ?>" aria-valuemin="0" aria-valuemax="100">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-auto">
                    <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
        <a href="ordendecompra.php"
            class="card-footer text-primary btn-block d-flex align-items-center justify-content-between small"
            style="text-decoration: none; background: rgba(0,0,0,0.03);">
            Ver más info
            <i class="fas fa-arrow-circle-right"></i>
        </a>
    </div>
</div>
////////////////////////////////////////////////////////



<ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
    <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown"
            aria-expanded="false">
            <i class="fas fa-user fa-fw"></i>
        </a>
        <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="navbarDropdown">
            <li>
                <a class="dropdown-item" data-bs-toggle="modal" href="#Opciones">
                    <i class="fas fa-cog fa-sm fa-fw me-2 text-gray-400"></i> Opciones
                </a>
            </li>
            <li>
                <a class="dropdown-item" data-bs-toggle="modal" href="#Activity" id="btnActivityLog">
                    <i class="fas fa-list fa-sm fa-fw me-2 text-gray-400"></i> Activity Log
                </a>
            </li>
            <li>
                <hr class="dropdown-divider" />
            </li>
            <li>
                <a class="dropdown-item text-danger" data-bs-toggle="modal" href="#staticBackdrop12">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw me-2 text-danger"></i> Salir
                </a>
            </li>
        </ul>
    </li>
</ul>



///////////#
script de activity log

<script>
document.addEventListener('DOMContentLoaded', function() {
    var activityModal = document.getElementById('Activity');
    var activityBody = document.getElementById('activityLogBody');
    var endpoint = '../PHP/get_product_activity_log.php';

    if (!activityModal || !activityBody) {
        return;
    }

    var renderMessage = function(message, isError) {
        activityBody.innerHTML = '';
        var row = document.createElement('tr');
        var cell = document.createElement('td');
        cell.colSpan = 7;
        cell.className = 'text-center ' + (isError ? 'text-danger' : 'text-muted');
        cell.textContent = message;
        row.appendChild(cell);
        activityBody.appendChild(row);
    };

    var renderRows = function(logs) {
        activityBody.innerHTML = '';

        if (!Array.isArray(logs) || logs.length === 0) {
            renderMessage('No hay registros de actividad.', false);
            return;
        }

        logs.forEach(function(log) {
            var row = document.createElement('tr');
            var columns = [
                log.ProductoId,
                log.Nombre,
                log.Marca,
                log.Cantidad,
                log.Accion,
                log.Descripcion,
                log.Fecha
            ];

            columns.forEach(function(value) {
                var cell = document.createElement('td');
                cell.textContent = value !== null && value !== undefined ? value : '';
                row.appendChild(cell);
            });

            activityBody.appendChild(row);
        });
    };

    var loadActivityLog = function() {
        renderMessage('Cargando actividad...', false);

        fetch(endpoint, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(function(response) {
                if (!response.ok) {
                    throw new Error('Error HTTP ' + response.status);
                }
                return response.json();
            })
            .then(function(payload) {
                if (!payload.success) {
                    throw new Error(payload.message || 'Error al cargar actividad.');
                }
                renderRows(payload.data);
            })
            .catch(function() {
                renderMessage('No se pudo cargar el Activity Log.', true);
            });
    };

    activityModal.addEventListener('show.bs.modal', loadActivityLog);
});
</script>


/////////////


<div class="col-md-6 mb-3">
    <label class="form-label">Fecha</label>
    <input type="date" name="FechaCreacion" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
</div>
/////////////////////////////////


<td class="text-center">
    <a href="requisicion.php?id=<?php echo $usuarios['IdIngreso']; ?>" class="btn btn-warning btn-sm">
        <i class="fas fa-file-invoice"></i> Requisición
    </a>

    <a href="../PHP/exportar_productos_bajos_stock_excel.php?id=<?php echo $usuarios['IdIngreso']; ?>"
        class="btn btn-success btn-sm">
        <i class="fas fa-file-excel"></i> Excel
    </a>
</td>



/////////////////stock bajo
<div class="card mb-4 shadow">
    <div class="card-header bg-danger text-white">
        <i class="fas fa-exclamation-triangle me-1"></i>
        Stock Ingresados (Bajo Stock)
    </div>
    <div class="card-body">
    </div>
</div>
//////////////

document.addEventListener('keydown', function(event) {
// Detectar Ctrl + U
if (event.ctrlKey && (event.key === 'u' || event.key === 'U')) {
event.preventDefault(); // Evita que el navegador abra el código fuente

// 1. Buscamos el elemento del modal por su ID
const modalElement = document.getElementById('staticBackdrop12');

// 2. Creamos o recuperamos la instancia de Bootstrap del modal
const modalSalir = new bootstrap.Modal(modalElement);

// 3. Lo mostramos en pantalla
modalSalir.show();
}
});



<?php
session_start();
include '../CONEXION/conexion.php';
?>

<?php
// 1. Contar total de productos distintos ingresados (Filas en la tabla ingreso)
$sql_ingresados = "SELECT COUNT(*) as total FROM ingreso WHERE Activo = 1";
$res_ingresados = $conexion->query($sql_ingresados);
$row_ingresados = $res_ingresados->fetch_assoc();
$total_productos = $row_ingresados['total'];

// 2. Retiros de Productos (Ajusta 'retiros' al nombre de tu tabla de salidas si existe)
// Si no tienes tabla de retiros, esto cuenta cuántos productos tienen stock > 0
$sql_retiros = "SELECT COUNT(*) as total FROM ingreso WHERE Cantidad > 0 AND Activo = 1";
$res_retiros = $conexion->query($sql_retiros);
$total_retiros = $res_retiros->fetch_assoc()['total'];

// 3. Ordenes de Compra Pendientes
$sql_ordenes = "SELECT COUNT(*) as total FROM ordendecompra WHERE EstadoOrden = 'Pendiente'";
$res_ordenes = $conexion->query($sql_ordenes);
$row_ordenes = $res_ordenes->fetch_assoc();
$total_ordenes = $row_ordenes['total'] ?? 0;

// 4. Productos bajos en Stock (Ejemplo: menos de 5 unidades)
$sql_bajo_stock = "SELECT COUNT(*) as total FROM ingreso WHERE Cantidad < 5 AND Activo = 1";
$res_bajo_stock = $conexion->query($sql_bajo_stock);
$total_bajo_stock = $res_bajo_stock->fetch_assoc()['total'];

// Determinar el color: si hay más de 0 productos con bajo stock, usar rojo (danger), si no, azul (info)
$color_alerta = ($total_bajo_stock > 0) ? "danger" : "info";
?>

//5. productos xon mayor stock
<?php
// Consulta para obtener los 5 productos con más stock
$sql_top_productos = "SELECT Nombre, Cantidad FROM ingreso WHERE Activo = 1 ORDER BY Cantidad DESC LIMIT 5";
$res_top = $conexion->query($sql_top_productos);

// Definir colores para las barras (opcional)
$colores_barras = ['bg-danger', 'bg-warning', 'bg-primary', 'bg-info', 'bg-success'];
$i = 0;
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
    <title>DASHBOARD</title>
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


    <div class="col-xl-2 col-md-4 mb-2"></div>

    <div class="container-fluid">

        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
            <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                    class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
        </div>
        <h1 class="mt-4">Tablero</h1>


        <!-- Content Row -->
        <div class="row">

            <!-- Earnings (Monthly) Card Example -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Productos Ingresados</div>


                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?php echo $total_productos; ?>
                                </div>



                            </div>
                            <div class="col-auto">
                                <i class="fas fa-calendar fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                    <a href="inventario.php"
                        class="card-footer text-primary btn-block d-flex align-items-center justify-content-between small"
                        style="text-decoration: none; background: rgba(0,0,0,0.03);">
                        Ver más info
                        <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <!-- Earnings (Monthly) Card Example -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Retiros de Productos</div>

                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?php echo $total_retiros; ?>
                                </div>


                            </div>
                            <div class="col-auto">
                                <i class="fas fa-thor-sign fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                    <a href="retiro_productos.php"
                        class="card-footer text-primary btn-block d-flex align-items-center justify-content-between small"
                        style="text-decoration: none; background: rgba(0,0,0,0.03);">
                        Ver más info
                        <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <!-- Earnings (Monthly) Card Example -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Ordenes de Compra
                                    pendiente
                                </div>
                                <div class="row no-gutters align-items-center">
                                    <div class="col-auto">
                                        <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">
                                            <?php echo $total_ordenes; ?>

                                        </div>

                                    </div>
                                    <div class="col">
                                        <div class="progress progress-sm mr-2">

                                            <?php
                                    // Ejemplo: la barra llega al 100% si hay 10 o más órdenes
                                    $progreso_ordenes = min(($total_ordenes / 10) * 100, 100);
                                ?>

                                            <div class="progress-bar bg-info" role="progressbar"
                                                style="width: <?php echo $progreso_ordenes; ?>%"
                                                aria-valuenow="<?php echo $total_ordenes; ?>" aria-valuemin="0"
                                                aria-valuemax="100">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                    <a href="ordencompra.php"
                        class="card-footer text-primary btn-block d-flex align-items-center justify-content-between small"
                        style="text-decoration: none; background: rgba(0,0,0,0.03);">
                        Ver más info
                        <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <!-- Pending Requests Card Example -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                    Requisiciones Pendientes</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">4</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-comments fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                    <a href="requi.php"
                        class="card-footer text-primary btn-block d-flex align-items-center justify-content-between small"
                        style="text-decoration: none; background: rgba(0,0,0,0.03);">
                        Ver más info
                        <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Content Row -->
        <div class="row">

            <!-- Content Column -->
            <div class="col-lg-6 mb-4">

                <!-- Project Card Example -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Productos más Ingresados</h6>
                    </div>


                    <div class="card-body">
                        <div class="card-body">
                            <?php
    if ($res_top->num_rows > 0) {
        while ($row = $res_top->fetch_assoc()) {
            // Calculamos un porcentaje relativo (ejemplo: basado en un máximo de 100 unidades)
            $porcentaje = min(($row['Cantidad'] / 100) * 100, 100);
            $color = $colores_barras[$i % 5]; // Rota los colores definidos arriba
            ?>

                            <h4 class="small font-weight-bold">
                                <?php echo $row['Nombre']; ?>
                                <span class="float-right"><?php echo $row['Cantidad']; ?> unidades</span>
                            </h4>
                            <div class="progress mb-4">
                                <div class="progress-bar <?php echo $color; ?>" role="progressbar"
                                    style="width: <?php echo $porcentaje; ?>%"
                                    aria-valuenow="<?php echo $row['Cantidad']; ?>" aria-valuemin="0"
                                    aria-valuemax="100">
                                </div>
                            </div>

                            <?php
            $i++;
        }
    } else {
        echo "<p class='text-center'>No hay datos disponibles</p>";
    }
    ?>
                        </div>

                    </div>



                    <a href="inventario.php"
                        class="card-footer text-primary btn-block d-flex align-items-center justify-content-between small"
                        style="text-decoration: none; background: rgba(0,0,0,0.03);">
                        Ver más info
                        <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>

            </div>

            <div class="col-xl-4 col-lg-5">
                <div class="card border-left-<?php echo $color_alerta; ?> shadow mb-4">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div
                                    class="text-xs font-weight-bold text-<?php echo $color_alerta; ?> text-uppercase mb-1">
                                    Productos bajos en Stock
                                </div>
                                <br>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?php echo $total_bajo_stock; ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i
                                    class="fas <?php echo ($total_bajo_stock > 0) ? 'fa-exclamation-triangle' : 'fa-calendar'; ?> fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>

                    <a href="ver_productos_bajos_en_stock.php"
                        class="card-footer text-<?php echo $color_alerta; ?> btn-block d-flex align-items-center justify-content-between small"
                        style="text-decoration: none; background: rgba(0,0,0,0.03);">
                        Ver más info
                        <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>




        </div>
    </div>
    </div>
    </div>







    <?php
include '../INCLUDE/footer.php';
?>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous">
    </script>
    <script src="js/scripts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    <script src="assets/demo/chart-area-demo.js"></script>
    <script src="assets/demo/chart-bar-demo.js"></script>
    <script src="assets/demo/chart-pie-demo.js"></script>
</body>


</html>






//inicio msj
<li class="nav-item dropdown no-arrow mx-1">
    <a class="nav-link dropdown-toggle" href="#" id="messagesDropdown" role="button" data-bs-toggle="dropdown">
        <i class="fas fa-envelope fa-fw text-white"></i>
        <span class="badge badge-counter"
            style="background-color: #1cc88a; color: white; position: absolute; transform: translate(-50%, -20%);">
            <?php echo $total_mensajes; ?>
        </span>
    </a>
    <div class="dropdown-list dropdown-menu dropdown-menu-end shadow animated--grow-in">
        <h6 class="dropdown-header bg-success border-success text-white">Usuarios Activos</h6>
        <a class="dropdown-item d-flex align-items-center" href="admin_usuarios.php">
            <div class="me-3">
                <div class="icon-circle bg-success text-white p-2 rounded-circle">
                    <i class="fas fa-user"></i>
                </div>
            </div>
            <div>
                Actualmente hay <?php echo $total_mensajes; ?> usuarios registrados.
            </div>
        </a>
    </div>
</li>

//fin msj













<form method="POST" action="login.php">
    <label>Usuario:</label>
    <input type="text" name="usuario" required
        value="<?php echo isset($_COOKIE['usuario_guardado']) ? $_COOKIE['usuario_guardado'] : ''; ?>">

    <label>Contraseña:</label>
    <div class="password-container" style="position: relative; display: flex; align-items: center;">
        <input type="password" name="contrasena" id="passwordField" required style="width: 100%; padding-right: 40px;">
        <button type="button" id="togglePassword"
            style="position: absolute; right: 10px; background: none; border: none; cursor: pointer; color: #555;">
            👁️
        </button>
    </div>

    <label>Rol de Acceso:</label>
    <select name="rol">
        <option value="Usuario">Usuario</option>
        <option value="Administrador">Administrador</option>
    </select>

    <button type="submit" class="btn-primary">Entrar</button>
</form>

<script>
const togglePassword = document.querySelector('#togglePassword');
const password = document.querySelector('#passwordField');

togglePassword.addEventListener('click', function(e) {
    // Alternar el tipo de atributo
    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
    password.setAttribute('type', type);

    // Opcional: Cambiar el icono (puedes usar emojis o FontAwesome)
    this.textContent = type === 'password' ? '👁️' : '🙈';
});
</script>
