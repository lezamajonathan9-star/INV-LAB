<div class="modal fade" id="modaleliminarordencompra" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="modalLabel">¿Eliminar Orden de Compra?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                La orden dejará de ser visible en el listado principal, pero se conservará en el historial del sistema.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <a id="btnConfirmarBaja" href="#" class="btn btn-danger">Confirmar Eliminación</a>
            </div>
        </div>
    </div>
</div>




<script>
var modalEliminar = document.getElementById('modaleliminarordencompra');
modalEliminar.addEventListener('show.bs.modal', function(event) {
    // Botón que disparó el modal
    var button = event.relatedTarget;
    // Extraer el ID del atributo data-id
    var idOrden = button.getAttribute('data-id');

    // Asignar la ruta con el ID al botón del modal
    var btnConfirmar = document.getElementById('btnConfirmarBaja');
    btnConfirmar.href = 'eliminar_orden_compra.php?id=' + idOrden;
});
</script>