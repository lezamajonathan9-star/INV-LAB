<div class="modal fade" id="staticedit" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-edit me-2"></i>Editar Producto
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            <form action="actualizar_ingreso.php" method="POST">
                <div class="modal-body">
                    <input hidden type="text" name="id_ingreso" id="edit_id">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nombre del Producto</label>
                            <input type="text" name="nombre" id="edit_nombre" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label font-weight-bold">Marca</label>
                            <select name="marca" id="edit_marca" class="form-select" required>
                                <option value="" selected disabled>Seleccione ...</option>
                                <?php
                            // Consulta a tu tabla existente según el diagrama
                            $sqlProv = "SELECT  IdMarca,NombreMarca FROM marca WHERE Estado = '1'";
                            $resProv = $conexion->query($sqlProv);
                            while($prov = $resProv->fetch_assoc()){
                                echo "<option value='".$prov['IdMarca']."'>".$prov['NombreMarca']."</option>";
                            }
                            ?>
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Descripción</label>
                            <textarea name="descripcion" id="edit_descripcion" class="form-control" rows="2"
                                required></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Cantidad</label>
                            <input type="number" name="cantidad" id="edit_cantidad" min="1" class="form-control"
                                required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label font-weight-bold">Proveedor</label>
                            <select name="proveedor" id="edit_proveedor" class="form-select" required>
                                <option value="" selected disabled>Seleccione proveedor...</option>
                                <?php
                            // Consulta a tu tabla existente según el diagrama
                            $sqlProv = "SELECT IdProveedor, NombreProveedor FROM proveedor WHERE Estado = 'Activo' OR Estado = '1'";
                            $resProv = $conexion->query($sqlProv);
                            while($prov = $resProv->fetch_assoc()){
                                echo "<option value='".$prov['IdProveedor']."'>".$prov['NombreProveedor']."</option>";
                            }
                            ?>
                            </select>
                        </div>


                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>