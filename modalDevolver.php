<div class="modal fade" id="modalDevolver" tabindex="-1">
    <div class="modal-dialog">
        <form action="devolver_producto.php" method="POST">
            <div class="modal-content">
                <div class="modal-body">
                    <p>Producto: <strong id="nombre_prod_modal"></strong></p>

                    <!-- Estos IDs deben ser iguales a los del script JS -->
                    <input type="hidden" name="id_retiro_modal" id="id_retiro_modal">
                    <input type="hidden" name="id_ingreso_modal" id="id_ingreso_modal">

                    <div class="mb-3">
                        <label>Cantidad a devolver (Máximo: <span id="cant_max_modal"></span>)</label>
                        <input type="number" name="cantidad_devolver" id="input_devolver" class="form-control" required
                            min="1">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Confirmar</button>
                </div>
            </div>
        </form>
    </div>
</div>