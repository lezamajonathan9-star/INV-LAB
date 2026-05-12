<div class="modal fade" id="modalCambioPass" tabindex="-1" aria-labelledby="cambioPassLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-warning">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="cambioPassLabel">
                    <i class="fas fa-lock me-2"></i>Actualizar Clave
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formCambioPass" action="../PHP/procesar_cambio_pass.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id_usuario" value="<?php echo $_SESSION['id_usuario']; ?>">

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Contraseña Actual</label>
                        <input type="password" name="pass_actual" class="form-control form-control-sm" required>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nueva Contraseña</label>
                        <input type="password" name="nueva_pass" id="nueva_pass" class="form-control form-control-sm"
                            required minlength="4">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Confirmar Nueva Contraseña</label>
                        <input type="password" name="confirmar_pass" id="confirmar_pass"
                            class="form-control form-control-sm" required minlength="4">
                    </div>
                    <div id="msgErrorPass" class="text-danger small d-none">Las contraseñas no coinciden.</div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-warning btn-sm fw-bold">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Validación simple antes de enviar
document.getElementById('formCambioPass').onsubmit = function(e) {
    var p1 = document.getElementById('nueva_pass').value;
    var p2 = document.getElementById('confirmar_pass').value;
    if (p1 !== p2) {
        e.preventDefault();
        document.getElementById('msgErrorPass').classList.remove('d-none');
        return false;
    }
};
</script>