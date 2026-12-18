{{-- Elegir el cliente activo del B2B (lo abre la pastilla «Cliente» de la barra; lo mueve public/js/b2b.js) --}}
@php $clienteActivoModal = app(\App\Services\ClienteActivo::class)->actual(); @endphp
<div class="modal fade" id="modal-cliente" tabindex="-1" aria-labelledby="modal-cliente-titulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-cliente-titulo"><i class="bi bi-shop"></i> ¿Con qué cliente trabajas?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <input type="search" class="form-control mb-3" id="modal-cliente-buscar" placeholder="Busca por nombre o código" autocomplete="off">
                <div id="modal-cliente-estado" class="text-muted small mb-2">Cargando tus clientes…</div>
                <div class="list-group" id="modal-cliente-lista"></div>
            </div>
            <div class="modal-footer">
                @if ($clienteActivoModal)
                    <button type="button" class="btn btn-outline-secondary me-auto" id="modal-cliente-quitar"><i class="bi bi-x-circle"></i> Quitar cliente</button>
                @endif
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
