<?php
session_start();
// Si quieres que solo usuarios logueados vean la página, puedes agregar:
if (!isset($_SESSION['NombreCompleto'])) {
    header("Location: ../LOGIN/login.php");
    exit();
}
?>


<?php
include '../MODALES/modal_mis_datos.php';

session_start();
include '../CONEXION/conexion.php';

if(!isset($_SESSION['id_usuario'])){
    header ('location: ../PHP/login.php');
}

?>


<?php
// 1. Contar total de productos distintos ingresados (Filas en la tabla ingreso)
// Contar productos activos que tengan Marca y Proveedor también activos
$sql_ingresados = "SELECT COUNT(*) as total
                   FROM ingreso I
                   INNER JOIN marca M ON I.Marca = M.IdMarca
                   INNER JOIN proveedor P ON I.Id_proveedor = P.IdProveedor
                   WHERE I.Activo = 1 AND M.Estado = 1 AND P.Estado = 1";

$res_ingresados = $conexion->query($sql_ingresados);
$row_ingresados = $res_ingresados->fetch_assoc();
$total_productos = $row_ingresados['total'] ?? 0;



// 2. Retiros de Productos (Ajusta 'retiros' al nombre de tu tabla de salidas si existe)
// Si no tienes tabla de retiros, esto cuenta cuántos productos tienen stock > 0
//$sql_retiros = "SELECT COUNT(*) as total FROM ingreso WHERE Cantidad > 0 AND Activo = 1";
//$res_retiros = $conexion->query($sql_retiros);
//$total_retiros = $res_retiros->fetch_assoc()['total'];

// 2. Obtener el Top 5 de productos más retirados (Ranking)
// Sumamos el total de todas las unidades que han salido del sistema
$sql_suma_retiros = "SELECT SUM(Total_Salidas) as total_historico FROM ingreso WHERE Activo = 1";
$res_suma = $conexion->query($sql_suma_retiros);
$row_suma = $res_suma->fetch_assoc();
$total_retiros_global = $row_suma['total_historico'] ?? 0;



// 3. Ordenes de Compra Activas (Todo lo que NO esté cancelado)
$sql_ordenes = "SELECT COUNT(*) as total
                FROM ordendecompra
                WHERE TRIM(LOWER(EstadoOrden)) <> 'cancelado'";

$res_ordenes = $conexion->query($sql_ordenes);
$row_ordenes = $res_ordenes->fetch_assoc();
$total_ordenes = $row_ordenes['total'] ?? 0;



// Ajustamos el progreso para que se llene según el volumen total
// (Por ejemplo, 100% al llegar a 50 órdenes)
$progreso_ordenes = ($total_ordenes > 0) ? min(($total_ordenes / 50) * 100, 100) : 0;


// 4. Productos bajos en Stock (Ejemplo: menos de 5 unidades)
$sql_bajo_stock = "SELECT COUNT(*) as total FROM ingreso WHERE Cantidad < 5 AND Activo=1"; $res_bajo_stock=$conexion->
    query($sql_bajo_stock);
    $total_bajo_stock = $res_bajo_stock->fetch_assoc()['total'];

    // Determinar el color: si hay más de 0 productos con bajo stock, usar rojo (danger), si no, azul (info)
    $color_alerta = ($total_bajo_stock > 0) ? "danger" : "info";
    ?>





<?php
// 5. Marca con mayor cantidad de productos

// Consulta para la Marca con mayor cantidad de productos distintos
$sql_marca_top = "SELECT M.NombreMarca, COUNT(I.IdIngreso) as total
                  FROM ingreso I
                  INNER JOIN marca M ON I.Marca = M.IdMarca
                  WHERE I.Activo = 1
                  GROUP BY I.Marca
                  ORDER BY total DESC LIMIT 1";

$res_marca_top = $conexion->query($sql_marca_top);
$row_marca = $res_marca_top->fetch_assoc();

// Asignación de variables con validación por si no hay datos
$nombre_marca_top = $row_marca['NombreMarca'] ?? "Sin datos";
$cantidad_marca_top = $row_marca['total'] ?? 0;
?>


<?php
// 6. Proveedor con mayor variedad de productos registrados
$sql_prov_top = "SELECT P.*, COUNT(I.IdIngreso) as total
                 FROM ingreso I
                 INNER JOIN proveedor P ON I.Id_proveedor = P.IdProveedor
                 WHERE I.Activo = 1
                 GROUP BY I.Id_proveedor
                 ORDER BY total DESC LIMIT 1";

$res_prov_top = $conexion->query($sql_prov_top);
$row_prov = $res_prov_top->fetch_assoc();

/**
 * Validación de nombre de columna:
 * Intentamos obtener 'Proveedor', si no existe probamos con 'Nombre'
 * o 'NombreProveedor' para evitar el error de "Unknown column".
 */
$nombre_prov_top = $row_prov['Proveedor'] ?? $row_prov['Nombre'] ?? $row_prov['NombreProveedor'] ?? "N/A";
$cantidad_prov_top = $row_prov['total'] ?? 0;
?>






<?php
// 1. Consulta para obtener los 5 productos con más stock
$sql_top_productos = "SELECT Nombre, Cantidad FROM ingreso WHERE Activo = 1 ORDER BY Cantidad DESC LIMIT 5";
$res_top = $conexion->query($sql_top_productos);

// 2. Definir colores para las barras
$colores_barras = ['bg-danger', 'bg-warning', 'bg-primary', 'bg-info', 'bg-success'];

// 3. Obtener el valor máximo para que las barras sean proporcionales
$productos_lista = [];
$max_stock = 0;

if ($res_top->num_rows > 0) {
    while ($fila = $res_top->fetch_assoc()) {
        $productos_lista[] = $fila;
        if ($fila['Cantidad'] > $max_stock) {
            $max_stock = $fila['Cantidad'];
        }
    }
}
// Si el máximo es 0 (evitar error), ponemos 100 por defecto
if ($max_stock <= 0) { $max_stock = 100; }
?>

//USuarios
// Contar total de usuarios registrados
<?php
$sql_usuarios = "SELECT COUNT(*) as total FROM usuarios where activo = 1"; // Ajusta 'usuarios' al nombre de tu tabla
$res_usuarios = $conexion->query($sql_usuarios);
$row_usuarios = $res_usuarios->fetch_assoc();
$total_usuarios = $row_usuarios['total'] ?? 0;
?>

//ingresos a la fecha de hoy
<?php
// Contar ingresos realizados en la fecha actual
// Usamos FechaIngreso que es el nombre real en tu tabla
$sql_hoy = "SELECT COUNT(*) as total FROM ingreso WHERE DATE(FechaIngreso) = CURDATE() AND Activo = 1";
$res_hoy = $conexion->query($sql_hoy);
$row_hoy = $res_hoy->fetch_assoc();
$total_hoy = $row_hoy['total'] ?? 0;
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


    <div id="layoutSidenav_content">

        <div class="container-fluid">

            <main>
                <div class="container-fluid px-4">
                    <h1 class="h3 mb-0 text-gray-800"> </h1>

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

                    <!--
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
-->
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Unidades Retiradas (Total)</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php echo number_format($total_retiros_global); ?> Unidades
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-box-open fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                            <a href="reporte_retiros.php"
                                class="card-footer text-warning btn-block d-flex align-items-center justify-content-between small"
                                style="text-decoration: none; background: rgba(0,0,0,0.03);">
                                Ir a realizar retiros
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
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            Ordenes de Compra
                                        </div>
                                        <div class="row no-gutters align-items-center">
                                            <div class="col-auto">
                                                <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">
                                                    <?php echo $total_ordenes; ?>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="progress progress-sm mr-2">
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
                                Ver listado completo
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
                            <a href="ver_requi_pendientes.php"
                                class="card-footer text-primary btn-block d-flex align-items-center justify-content-between small"
                                style="text-decoration: none; background: rgba(0,0,0,0.03);">
                                Ver más info
                                <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>
                </div>


                <div class="row">
                    <div class="col-xl-6 col-md-6 mb-4">
                        <div class="card border-left-dark shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">
                                            Marca con más Variedad</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php echo $nombre_marca_top; ?>
                                        </div>
                                        <div class="text-muted small">
                                            <?php echo $cantidad_marca_top; ?> productos distintos
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-tags fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-6 col-md-6 mb-4">
                        <div class="card border-left-secondary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                                            Proveedor Principal</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php echo $nombre_prov_top; ?>
                                        </div>
                                        <div class="text-muted small">
                                            Suministra <?php echo $cantidad_prov_top; ?> productos
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-truck-loading fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="row">




                    <div class="col-lg-6 mb-4">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Productos más Ingresados</h6>
                            </div>
                            <div class="card-body">
                                <?php
                if (!empty($productos_lista)) {
                    $idx = 0;
                    foreach ($productos_lista as $prod) {
                        $porcentaje = ($prod['Cantidad'] / $max_stock) * 100;
                        $color_actual = $colores_barras[$idx % 5];
                ?>
                                <h4 class="small font-weight-bold">
                                    <?php echo $prod['Nombre']; ?>
                                    <span class="float-right"><?php echo $prod['Cantidad']; ?> unidades</span>
                                </h4>
                                <div class="progress mb-4">
                                    <div class="progress-bar <?php echo $color_actual; ?>" role="progressbar"
                                        style="width: <?php echo $porcentaje; ?>%"
                                        aria-valuenow="<?php echo $prod['Cantidad']; ?>" aria-valuemin="0"
                                        aria-valuemax="<?php echo $max_stock; ?>">
                                    </div>
                                </div>
                                <?php
                        $idx++;
                    }
                } else {
                    echo "<p class='text-center'>No hay datos disponibles</p>";
                }
                ?>
                            </div>
                            <a href="mas_ingresados.php"
                                class="card-footer text-primary btn-block d-flex align-items-center justify-content-between small"
                                style="text-decoration: none; background: rgba(0,0,0,0.03);">
                                Ver más info <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="col-xl-3 col-lg-4">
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


                    <div class="col-xl-3 col-lg-4">
                        <div class="card border-left-<?php echo $color_alerta; ?> shadow mb-4">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Usuarios Registrados
                                        </div>
                                        <br>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php echo $total_usuarios; ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i
                                            class="fas <?php echo ($total_bajo_stock > 0) ? 'fa-exclamation-triangle' : 'fa-calendar'; ?> fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>

                            <a href="ver_usuarios.php"
                                class="card-footer text-primary btn-block d-flex align-items-center justify-content-between small"
                                style="text-decoration: none; background: rgba(0,0,0,0.03);">
                                Ver listado
                                <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-dark shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">
                                            INGRESOS (HOY: <?php echo date("d/m/Y"); ?>)</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php echo $total_hoy; ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-shipping-fast fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                            <a href="ver_registros_hoy.php"
                                class="card-footer text-dark btn-block d-flex align-items-center justify-content-between small"
                                style="text-decoration: none; background: rgba(0,0,0,0.03);">
                                Ver registros de hoy
                                <i class="fas fa-arrow-circle-right"></i>
                            </a>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous">
    </script>
    <script src="assets/demo/chart-area-demo.js"></script>
    <script src="assets/demo/chart-bar-demo.js"></script>
    <script src="assets/demo/chart-pie-demo.js"></script>
</body>


</html>