<div class="modal fade" id="modalEliminarUsuario" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirmar Eliminación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="eliminar_usuario.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id_usuario" id="delete_id_user">
                    <p>¿Estás seguro de que deseas eliminar al usuario <strong id="delete_nombre_user"></strong>?</p>
                    <p class="text-muted small">Esta acción marcará al usuario como inactivo.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger">Sí, Eliminar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Script para pasar los datos al modal de eliminación
const modalEliminarUser = document.getElementById('modalEliminarUsuario');
modalEliminarUser.addEventListener('show.bs.modal', event => {
    const button = event.relatedTarget;
    const id = button.getAttribute('data-id');
    const nombre = button.getAttribute('data-nombre');

    document.getElementById('delete_id_user').value = id;
    document.getElementById('delete_nombre_user').textContent = nombre;
});
</script>