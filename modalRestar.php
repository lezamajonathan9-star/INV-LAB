<div class="modal fade" id="modalRestar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">Registrar Salida de Producto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="restar_producto.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id_ingreso" id="restar_id">
                    <p>Producto: <strong id="restar_nombre"></strong></p>
                    <p>Stock actual: <span class="badge bg-info" id="restar_stock"></span></p>
                    <div class="mb-3">
                        <label class="form-label">Cantidad a restar:</label>
                        <input type="number" name="cantidad_restar" class="form-control" value="1" min="1" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-warning">Confirmar Resta</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // JS para llenar el modal de resta
    const modalRestar = document.getElementById('modalRestar');
    modalRestar.addEventListener('show.bs.modal', event => {
        const button = event.relatedTarget;
        document.getElementById('restar_id').value = button.getAttribute('data-id');
        document.getElementById('restar_nombre').textContent = button.getAttribute('data-nombre');
        document.getElementById('restar_stock').textContent = button.getAttribute('data-cantidad');
    });
</script>