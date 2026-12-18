{{-- Submenú B2B: la misma franja que el submenú del CRM (layouts/crm_menu) --}}
<div class="unified-subbar">
    <div class="container">
        <nav class="navbar navbar-expand navbar-default" id="submenu">
            <span class="subbar-label"><i class="bi bi-box-seam"></i> B2B</span>
            <ul class="navbar-nav">
                <li class="nav-item {{ request()->is('pedidos*') ? 'active' : '' }}"><a class="nav-link" href="{{ url('/pedidos') }}">Mis pedidos</a></li>
                <li class="nav-item {{ request()->is('stock*') ? 'active' : '' }}"><a class="nav-link" href="{{ url('/stock') }}">Stock</a></li>
                <li class="nav-item {{ request()->is('proximamente/catalogo') ? 'active' : '' }}"><a class="nav-link" href="{{ url('/proximamente/catalogo') }}">Catálogo</a></li>
                <li class="nav-item {{ request()->is('proximamente/ofertas') ? 'active' : '' }}"><a class="nav-link" href="{{ url('/proximamente/ofertas') }}">Ofertas</a></li>
            </ul>
        </nav>
    </div>
</div>
