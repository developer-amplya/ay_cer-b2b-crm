{{-- Menú superior en Bootstrap 5 (sustituirá a layouts/menu al terminar la migración) --}}
<div class="unified-topbar">
    <div class="container">
        <nav class="navbar navbar-expand-md navbar-light navbar-default unified-navbar">
            <div class="container-fluid">

                <a class="navbar-brand unified-brand" href="{{ url('/inicio') }}" title="Ir a Inicio">
                    <img src="{{ asset('images/logo-tilepeak.png') }}" alt="Tile Peak">
                </a>
                <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#main-menu" aria-controls="main-menu" aria-expanded="false" aria-label="Mostrar menú">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="main-menu">
                    <ul class="navbar-nav navbar-left me-auto">
                        <li class="nav-item"><a class="nav-link {{ request()->is('/', 'inicio') ? 'active' : '' }}" href="{{ url('/inicio') }}">Inicio</a></li>
                        @if (!in_array('crm',auth()->user()->accesos))
                            <li class="nav-item"><a class="nav-link {{ request()->is('crm', 'visitas*', 'fclientes*') ? 'active' : '' }}" href="{{ url('/crm') }}">CRM</a></li>
                        @endif
                        {{-- B2B: lo que aún no está hecho abre «Próximamente» --}}
                        <li class="nav-item"><a class="nav-link {{ request()->is('proximamente/catalogo') ? 'active' : '' }}" href="{{ url('/proximamente/catalogo') }}">Catálogo</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->is('proximamente/ofertas') ? 'active' : '' }}" href="{{ url('/proximamente/ofertas') }}">Ofertas</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->is('pedidos*') ? 'active' : '' }}" href="{{ url('/pedidos') }}">Mis pedidos</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->is('stock*') ? 'active' : '' }}" href="{{ url('/stock') }}">Stock</a></li>
                    </ul>

                    <ul class="navbar-nav unified-nav-right align-items-md-center">
                        <li class="nav-item">
                            <a class="nav-link enlace-tooltip nav-icon-only" href="{{ url('/mapa_web') }}" target="_blank" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Mapa Web (nueva ventana)">
                                <i class="bi bi-sliders"></i><span class="d-inline d-md-none"> Mapa Web</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link enlace-tooltip nav-icon-only" href="{{ url('/ayuda') }}" target="_blank" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Ayuda (nueva ventana)">
                                <i class="bi bi-info-circle"></i><span class="d-inline d-md-none"> Ayuda</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            @if (count(Auth::user()->lista_ejercicios) > 1)
                                <a class="nav-link enlace-tooltip nav-badge-pill" href="{{ url('/cambio_bd') }}" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Cambiar ejercicio ({{ strtoupper(Auth::user()->gestora) }})">
                                    <i class="bi bi-card-list"></i>
                                    <span>{{ !empty(Auth::user()->gestora) ? strtoupper(Auth::user()->gestora).' · ' : '' }}{{ strtoupper(Auth::user()->ejercicio) }}</span>
                                </a>
                            @else
                                <a class="nav-link nav-badge-pill" href="#">
                                    <i class="bi bi-briefcase"></i>
                                    <span>{{ !empty(Auth::user()->gestora) ? strtoupper(Auth::user()->gestora).' · ' : '' }}{{ strtoupper(Auth::user()->ejercicio) }}</span>
                                </a>
                            @endif
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link nav-user-pill dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person"></i>
                                <span>{{ Auth::user()->nombre }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ url('/proximamente/vencimientos') }}"><i class="bi bi-receipt"></i> Vencimientos y facturas</a></li>
                                <li><a class="dropdown-item" href="{{ url('/proximamente/estadisticas') }}"><i class="bi bi-bar-chart"></i> Estadísticas</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            {{-- Cliente activo del B2B (ClienteActivo); el modal está en b2b/_modal_cliente --}}
                            @php $clienteActivo = app(\App\Services\ClienteActivo::class)->actual(); @endphp
                            <a href="#" class="nav-link nav-client-pill" id="cliente-activo" data-bs-toggle="modal" data-bs-target="#modal-cliente" title="{{ $clienteActivo ? $clienteActivo['codigo'].' · '.$clienteActivo['nombre'] : 'Elige el cliente con el que trabajas' }}">
                                <i class="bi bi-shop"></i>
                                <span>{{ $clienteActivo ? 'Cliente: '.$clienteActivo['nombre'] : 'Elige cliente' }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            {{-- Cuenta atrás del cierre por inactividad (CierreInactividad); la mueve public/js/scripts.js --}}
                            @php $segundosInactividad = (int) config('session.inactividad', 600); @endphp
                            <span class="nav-link nav-timer-pill" id="contador-inactividad" data-segundos="{{ $segundosInactividad }}" title="Si no haces nada en este tiempo, cerramos tu sesión">
                                <i class="bi bi-clock"></i>
                                <span class="d-none d-lg-inline">Desconexión:</span>
                                <span id="contador-inactividad-texto">{{ sprintf('%02d:%02d', intdiv($segundosInactividad, 60), $segundosInactividad % 60) }}</span>
                            </span>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-logout-btn" href="{{ url('/logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" title="Cerrar sesión">
                                <i class="bi bi-box-arrow-right"></i> <span>Salir</span>
                            </a>
                        </li>
                    </ul>
                    <form id="logout-form" action="{{ url('/logout') }}" method="POST" style="display: none;">
                        {{ csrf_field() }}
                        <input type="hidden" name="motivo" id="logout-motivo" value="">
                    </form>
                </div>
            </div>
        </nav>
    </div>
</div>
