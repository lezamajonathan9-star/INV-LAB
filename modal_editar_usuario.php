<div class="modal fade" id="editarusuario" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabeledit" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-edit me-2"></i>Editar Usuario
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            <form action="actualizar_ingreso_usuario.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id_usuario" id="edit_id_user">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nombre Completo</label>
                            <input type="text" name="NombreCompleto" id="edit_nombre_user" class="form-control"
                                required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Usuario (Login)</label>
                            <input type="text" name="Usuario" id="edit_login_user" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Rol</label>
                            <select name="Rol" id="edit_rol_user" class="form-select" required>
                                <option value="Administrador">Administrador</option>
                                <option value="Usuario">Usuario</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Estado</label>
                            <select name="Activo" id="edit_activo_user" class="form-select" required>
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

            <script>
            const modalEditarUser = document.getElementById('editarusuario');
            modalEditarUser.addEventListener('show.bs.modal', event => {
                const button = event.relatedTarget;

                // Extraer datos del botón
                const id = button.getAttribute('data-id');
                const nombre = button.getAttribute('data-nombre');
                const usuario = button.getAttribute('data-usuario');
                const rol = button.getAttribute('data-rol');
                const estado = button.getAttribute('data-estado');

                // Asignar a los campos del modal
                document.getElementById('edit_id_user').value = id;
                document.getElementById('edit_nombre_user').value = nombre;
                document.getElementById('edit_login_user').value = usuario;
                document.getElementById('edit_rol_user').value = rol;
                document.getElementById('edit_activo_user').value = estado;
            });
            </script>


        </div>
    </div>
</div>