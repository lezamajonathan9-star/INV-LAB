<div class="modal fade" id="modalMisDatos" tabindex="-1" aria-labelledby="perfilModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title" id="perfilModalLabel">
                    <i class="fas fa-user-circle me-2"></i>Perfil de Usuario
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">

                <div id="perfilFotoContenedor" class="mb-4 d-flex justify-content-center">
                    <?php 
    
    $foto = !empty($_SESSION['FotoPerfil']) ? $_SESSION['FotoPerfil'] : 'default.png'; 
    ?>
                    <img src="../FOTOS_PERFIL_USUARIOS/<?php echo $foto; ?>" class="rounded-circle img-thumbnail"
                        style="width: 150px; height: 150px; object-fit: cover;"
                        onerror="this.src='https://static.vecteezy.com/system/resources/previews/024/983/914/large_2x/simple-user-default-icon-free-png.png';">
                </div>
                <!-- 
                    <form id="formSubirFoto" enctype="multipart/form-data" class="mb-4">
                        <input type="hidden" name="id_usuario" id="info_id_user_foto">
                        <div class="input-group input-group-sm mb-3">
                            <input type="file" name="foto" class="form-control" accept="image/*" required>
                            <button class="btn btn-outline-primary" type="submit">Subir Foto</button>
                        </div>
                    </form>
-->
                <div class="text-start px-4">
                    <p><strong>Nombre:</strong> <span id="perfilNombre"></span></p>
                    <p><strong>Usuario:</strong> @<span id="perfilUsuario"></span></p>
                    <p><strong>Rol:</strong> <span id="perfilRol" class="badge bg-info"></span></p>
                    <p><strong>ID Usuario:</strong> #<span id="perfilId"></span></p>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between">

                <button type="button" class="btn btn-warning btn-sm text-dark" data-bs-toggle="modal"
                    data-bs-target="#modal_reset_pass">
                    <i class="fas fa-key fa-sm"></i> Cambiar Contraseña
                </button>

                <!--

<button type="button" class="btn btn-warning btn-sm fw-bold" 
        data-bs-toggle="modal" 
        data-bs-target="#modalCambioPass">
    <i class="fas fa-key me-1"></i> Cambiar Contraseña
</button>
-->



                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>


<script>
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