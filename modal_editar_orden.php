<div class="modal fade" id="modaleditarorden" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="exampleModalLabel"><i class="fas fa-edit"></i> Editar Orden de Compra</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="actualizar_orden.php" method="POST">
                <div class="modal-body">
                    <input hidden type="text" name="id_orden" id="edit_id">

                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Producto / Activo</label>
                            <input type="text" name="producto" id="edit_producto" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Cantidad</label>
                            <input type="number" name="cantidad" id="edit_cantidad" class="form-control" min="1"
                                required>
                        </div>


                        <div class="col-md-4">
                            <label class="form-label fw-bold">Precio Unitario</label>
                            <input type="number" name="precio" id="edit_precio" class="form-control" step="0.01"
                                min="0.01" required>

                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Estado</label>
                            <select name="estado" id="edit_estado" class="form-select">
                                <option value="Pendiente">Pendiente</option>
                                <option value="Ordenado">Ordenado</option>
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold">Notas</label>
                            <textarea name="notas" id="edit_notas" class="form-control" rows="2"></textarea>
                        </div>
                    </div>


                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                    </div>
            </form>

        </div>
    </div>
</div>

<!--

<script>
const modalEditar = document.getElementById('modaleditarorden');
modalEditar.addEventListener('show.bs.modal', event => {
    const button = event.relatedTarget; // Botón que abrió el modal

    // Extraemos la información de los atributos data- que pusimos en el paso 1
    const id = button.getAttribute('data-id');
    const producto = button.getAttribute('data-producto');
    const cantidad = button.getAttribute('data-cantidad');
    const precio = button.getAttribute('data-precio');
    const estado = button.getAttribute('data-estado');
    const notas = button.getAttribute('data-notas');

    // Insertamos los valores en los campos del formulario por su ID
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_producto').value = producto;
    document.getElementById('edit_cantidad').value = cantidad;
    document.getElementById('edit_precio').value = precio;
    document.getElementById('edit_estado').value = estado;
    document.getElementById('edit_notas').value = notas;
});
</script>

-->
<script>
document.addEventListener('DOMContentLoaded', function() {
    var modalEditar = document.getElementById('modaleditarorden');
    modalEditar.addEventListener('show.bs.modal', function(event) {
        var button = event.relatedTarget; // Botón que presionaste

        // Extraer info de los atributos data-
        var id = button.getAttribute('data-id');
        var producto = button.getAttribute('data-producto');
        var cantidad = button.getAttribute('data-cantidad');
        var precio = button.getAttribute('data-precio');
        var estado = button.getAttribute('data-estado');
        var notas = button.getAttribute('data-notas');

        // Llenar los campos del formulario por su ID
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_producto').value = producto;
        document.getElementById('edit_cantidad').value = cantidad;
        document.getElementById('edit_precio').value = precio;
        document.getElementById('edit_notas').value = notas;

        // Seleccionar el estado en el select
        var selectEstado = document.getElementById('edit_estado');
        if (estado) selectEstado.value = estado;

        // DEBUG: Si el precio sigue fallando, abre la consola (F12) y verás esto:
        console.log("Datos cargados -> ID:", id, "Precio:", precio, "Estado:", estado);
    });
});
</script>