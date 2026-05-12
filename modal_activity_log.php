<div class="modal fade" id="Activity" tabindex="-1" aria-labelledby="activityLogLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="activityLogLabel">Activity Log</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-sm align-middle" id="activityLogTable">
                        <thead class="table-dark">
                            <tr>
                                <th>ProductoId</th>
                                <th>Nombre</th>
                                <th>Marca</th>
                                <th>Cantidad</th>
                                <th>Accion</th>
                                <th>Descripcion</th>
                                <th>Usuario</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody id="activityLogBody">
                            <tr>
                                <td colspan="8" class="text-center text-muted">Abrí el modal para cargar la actividad.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    if (window.__activityLogBound) {
        return;
    }
    window.__activityLogBound = true;

    document.addEventListener('DOMContentLoaded', function() {
        var activityModal = document.getElementById('Activity');
        var activityBody = document.getElementById('activityLogBody');
        var endpoint = '../PHP/get_product_activity_log.php';

        if (!activityModal || !activityBody) {
            return;
        }

        var renderMessage = function(message, isError) {
            activityBody.innerHTML = '';
            var row = document.createElement('tr');
            var cell = document.createElement('td');
            cell.colSpan = 8;
            cell.className = 'text-center ' + (isError ? 'text-danger' : 'text-muted');
            cell.textContent = message;
            row.appendChild(cell);
            activityBody.appendChild(row);
        };

        var renderRows = function(logs) {
            activityBody.innerHTML = '';

            if (!Array.isArray(logs) || logs.length === 0) {
                renderMessage('No hay registros de actividad.', false);
                return;
            }

            logs.forEach(function(log) {
                var row = document.createElement('tr');
                var columns = [
                    log.ProductoId,
                    log.Nombre,
                    log.Marca,
                    log.Cantidad,
                    log.Accion,
                    log.Descripcion,
                    log.Usuario,
                    log.Fecha
                ];

                columns.forEach(function(value) {
                    var cell = document.createElement('td');
                    cell.textContent = value !== null && value !== undefined ? value : '';
                    row.appendChild(cell);
                });

                activityBody.appendChild(row);
            });
        };

        var loadActivityLog = function() {
            renderMessage('Cargando actividad...', false);

            fetch(endpoint, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(function(response) {
                    if (!response.ok) {
                        throw new Error('Error HTTP ' + response.status);
                    }
                    return response.json();
                })
                .then(function(payload) {
                    if (!payload.success) {
                        throw new Error(payload.message || 'Error al cargar actividad.');
                    }
                    renderRows(payload.data);
                })
                .catch(function() {
                    renderMessage('No se pudo cargar el Activity Log.', true);
                });
        };

        activityModal.addEventListener('show.bs.modal', loadActivityLog);
    });
})();
</script>