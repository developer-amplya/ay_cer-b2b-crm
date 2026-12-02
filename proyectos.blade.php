@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.proyectos_menu')

<div class="container" id="bodyContent">
    <div class="dashboard-hero" style="margin-top: 8px;">
        <div>
            <h2>Proyectos y Obras</h2>
            <p>Control global, indicadores financieros (KPIs), resultados mensuales y mapa de seguimiento de proyectos.</p>
        </div>
    </div>

    <div class="dashboard-grid">
        @if (!in_array('obras-visor-global', auth()->user()->accesos))
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="glyphicon glyphicon-stats"></i></div>
                    <h3 class="module-card-title">Visor Global de Proyectos</h3>
                </div>
                <p style="font-size: 13px; color: #57534e; margin-bottom: 14px;">
                    Visión 360° de obras en ejecución: KPIs de avance, margen, CPI, tasa de éxito de estudios, distribución de gastos por naturaleza, comparativa mensual y mapa geográfico.
                </p>
                <div class="module-card-links">
                    <a href="{{ url('/obras-visor-global') }}" class="module-chip">
                        <i class="glyphicon glyphicon-dashboard"></i> Abrir Visor Global
                    </a>
                </div>
            </div>
        </div>
        @endif

        @if (!in_array('capitulos', auth()->user()->accesos))
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="glyphicon glyphicon-list-alt"></i></div>
                    <h3 class="module-card-title">Capítulos</h3>
                </div>
                <p style="font-size: 13px; color: #57534e; margin-bottom: 14px;">
                    Mantenimiento de capítulos de presupuestos y obras, con vinculación a grupos de tesorería, grupos de margen e importación masiva.
                </p>
                <div class="module-card-links">
                    <a href="{{ url('/capitulos?menu=proyectos') }}" class="module-chip">
                        <i class="glyphicon glyphicon-folder-open"></i> Abrir Capítulos
                    </a>
                </div>
            </div>
        </div>
        @endif

        @if (!in_array('presupuestos', auth()->user()->accesos))
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="glyphicon glyphicon-briefcase"></i></div>
                    <h3 class="module-card-title">Estudio Obra</h3>
                </div>
                <p style="font-size: 13px; color: #57534e; margin-bottom: 14px;">
                    Elaboración de estudios y presupuestos de obra en 3 opciones (A/B/C), editor jerárquico en árbol, diagrama de Gantt, mediciones, revisiones e impresión PDF.
                </p>
                <div class="module-card-links">
                    <a href="{{ url('/presupuestos?menu=proyectos') }}" class="module-chip">
                        <i class="glyphicon glyphicon-folder-open"></i> Abrir Estudio Obra
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

@endsection
