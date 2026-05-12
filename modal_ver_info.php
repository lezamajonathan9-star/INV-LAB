<div class="modal fade" id="modalVerInfo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">Perfil de Usuario</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <div class="mb-3">
                    <img id="info_foto_preview" src="/../FOTOS_PERFIL_USUARIOS/default.png"
                        class="rounded-circle border shadow" style="width: 150px; height: 150px; object-fit: cover;">
                </div>

                <form id="formSubirFoto" enctype="multipart/form-data" class="mb-4">
                    <input type="hidden" name="id_usuario" id="info_id_user_foto">
                    <div class="input-group input-group-sm mb-3">
                        <input type="file" name="foto" class="form-control" accept="image/*" required>
                        <button class="btn btn-outline-primary" type="submit">Subir Foto</button>
                    </div>

                </form>

                <hr>

                <div class="text-start px-4">
                    <p><strong>Nombre:</strong> <span id="info_nombre"></span></p>
                    <p><strong>Usuario:</strong> @<span id="info_usuario"></span></p>
                    <p><strong>Rol:</strong> <span id="info_rol" class="badge bg-info text-dark"></span></p>
                    <p><strong>Miembro desde:</strong> <span id="info_fecha"></span></p>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-warning" onclick="abrirResetPass()">
                    <i class="fas fa-key"></i> Resetear Contraseña
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<script>
const modalVerInfo = document.getElementById('modalVerInfo');
modalVerInfo.addEventListener('show.bs.modal', event => {
    const button = event.relatedTarget;

    // Capturar datos
    const id = button.getAttribute('data-id');
    const nombre = button.getAttribute('data-nombre');
    const usuario = button.getAttribute('data-usuario');
    const rol = button.getAttribute('data-rol');
    const fecha = button.getAttribute('data-fecha');
    const foto = button.getAttribute('data-foto');

    // Asignar a los elementos del modal
    document.getElementById('info_id_user_foto').value = id;
    document.getElementById('info_nombre').textContent = nombre;
    document.getElementById('info_usuario').textContent = usuario;
    document.getElementById('info_rol').textContent = rol;
    document.getElementById('info_fecha').textContent = fecha;
    // Busca esta línea dentro del <script> de tu modal_ver_info.php y cámbiala:
    document.getElementById('info_foto_preview').src = "../FOTOS_PERFIL_USUARIOS/" + foto;
});


// Dentro del <script> de modal_ver_info.php
function abrirResetPass() {
    // 1. Obtener el ID que ya tenemos en el modal de Info
    const id = document.getElementById('info_id_user_foto').value;

    // 2. Cerrar el modal actual (Ver Info)
    const modalInfoEl = document.getElementById('modalVerInfo');
    const modalInfoBS = bootstrap.Modal.getInstance(modalInfoEl);
    modalInfoBS.hide();

    // 3. Pasar el ID al input del modal de Reset
    document.getElementById('id_user_reset').value = id;

    // 4. Abrir el modal de Reset
    const modalReset = new bootstrap.Modal(document.getElementById('modalResetPass'));
    modalReset.show();
}



// Subida de foto por AJAX
document.getElementById('formSubirFoto').onsubmit = function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    fetch('subir_foto_usuario.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            alert(data);
            location.reload(); // Recargar para ver los cambios
        });

};
</script>