<div class="modal fade" id="editar_marca" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabeledit" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-edit me-2"></i>Editar Marca
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            <form action="actualizar_ingreso_marca.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id_marca" id="edit_id_marca">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nombre de Marca</label>
                            <input type="text" name="NombreMarca" id="edit_nombre_marca" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Estado</label>
                            <select name="EstadoMarca" id="edit_estado_marca" class="form-select" required>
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
const modalEditarMarca = document.getElementById('editar_marca');
modalEditarMarca.addEventListener('show.bs.modal', event => {
    const button = event.relatedTarget; // Botón que abrió el modal

    // Extraer la info de los atributos data- del botón
    const id = button.getAttribute('data-id');
    const nombre = button.getAttribute('data-nombre');
    const estado = button.getAttribute('data-estado');

    // Asignar a los campos del modal por su ID corregido
    document.getElementById('edit_id_marca').value = id;
    document.getElementById('edit_nombre_marca').value = nombre;
    document.getElementById('edit_estado_marca').value = estado;
});
</script>