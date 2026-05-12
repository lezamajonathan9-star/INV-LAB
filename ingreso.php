<?php
session_start();
include '../CONEXION/conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $desc = $_POST['descripcion'];
    $cant = $_POST['cantidad'];

    // Ajusta los nombres de las columnas a los de tu tabla 'ingreso'
    $sql = "INSERT INTO ingreso (Nombre,Descripcion, Cantidad,Proveedor, FechaIngreso)
            VALUES (?, ?, ?, NOW())";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ssi", $nombre, $desc, $cant);

    if ($stmt->execute()) {
        header("Location: " . $_SERVER['HTTP_REFERER']); // Regresa a la página anterior
    } else {
        echo "Error: " . $conexion->error;
    }
}
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Gestión de Inventario</h1>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-plus me-1"></i> Ingresar Nuevo Producto
        </div>
        <div class="card-body">
            <form method="POST" action="procesar_ingreso.php">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Nombre del Producto</label>
                        <input type="text" name="nombre" class="form-control" placeholder="Ej. Multímetro" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Descripción / Marca</label>
                        <input type="text" name="descripcion" class="form-control" placeholder="Ej. Fluke 115" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Cantidad</label>
                        <input type="number" name="cantidad" class="form-control" value="1" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Proveedot</label>
                        <input type="number" name="cantidad" class="form-control" value="1" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Fecha</label>
                        <input type="number" name="cantidad" class="form-control" value="1" required>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-success w-100">Guardar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i> Stock Actual
        </div>
        <div class="card-body">
            <table id="datatablesSimple">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Cantidad</th>
                        <th>Fecha Ingreso</th>
                        <th>Proveedor</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Corregimos la consulta: SELECT para mostrar datos
                    $sql = "SELECT * FROM ingreso ";
                    $resultado = $conexion->query($sql);

                    while ($producto = $resultado->fetch_assoc()) {
                    ?>
                    <tr>
                        <td><?php echo $producto["Nombre"]; ?></td>
                        <td><?php echo $producto["Descripcion"]; ?></td>
                        <td><?php echo $producto["Cantidad"]; ?></td>
                        <td><?php echo $producto["Proveedor"]; ?></td>
                        <td><?php echo $producto[""]; ?></td>
                        <td>
                            <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
