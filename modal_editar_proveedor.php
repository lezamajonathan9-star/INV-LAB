<div class="modal fade" id="editarproveedor" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-edit me-2"></i>Editar Proveedor
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>


            <form action="actualizar_ingreso_proveedores.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id_proveedor" id="edit_id">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nombre del Proveedor</label>
                            <input type="text" name="NombreProveedor" id="edit_nombreproveedor" class="form-control"
                                required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Teléfono</label>
                            <input type="number" name="NumeroProveedor" id="edit_tel" class="form-control" required>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold">Estado del Proveedor</label>
                            <select name="EstadoProveedor" id="edit_estado" class="form-select">
                                <option value="1">Activo</option>
                                <option value="0">Inactivo</option>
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



<script>
document.addEventListener("DOMContentLoaded", function() {

    const modal = document.getElementById('editarproveedor');

    modal.addEventListener('show.bs.modal', function(event) {

        const button = event.relatedTarget;

        if (!button) {
            console.log("No hay botón");
            return;
        }

        const id = button.dataset.id;
        const nombre = button.dataset.nombre;
        const tel = button.dataset.tel;
        const estado = button.dataset.estado;

        console.log("ID que entra:", id);

        document.querySelector('input[name="id_proveedor"]').value = id;
        document.querySelector('input[name="NombreProveedor"]').value = nombre;
        document.querySelector('input[name="NumeroProveedor"]').value = tel;
        document.querySelector('select[name="EstadoProveedor"]').value = estado;
    });

});

const modalEliminar = document.getElementById('modalEliminar');

if (modalEliminar) {
    modalEliminar.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        document.getElementById('delete_id').value = button.getAttribute('data-id');
    });
}


// <!--para modal de crud se incluye: en este caso para eliminar::: 
</script>