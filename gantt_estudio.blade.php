<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Diagrama de Gantt - Estudio {{ $reg['id'] ?? '' }} (Opc. {{ $opcion }})</title>
    <style>
        @page { margin: 12mm 10mm; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #1f2937; margin: 0; }
        .hdr { width: 100%; border-bottom: 2px solid #ea580c; padding-bottom: 6px; margin-bottom: 10px; }
        .hdr-table { width: 100%; border-collapse: collapse; }
        .hdr-title { font-size: 14px; font-weight: bold; color: #1c1917; }
        .hdr-sub { font-size: 9px; color: #4b5563; margin-top: 2px; }
        .meta { text-align: right; font-size: 9px; color: #374151; }
        .gantt-tbl { width: 100%; border-collapse: collapse; table-layout: fixed; }
        .gantt-tbl th, .gantt-tbl td { border: 1px solid #d1d5db; padding: 3px 4px; vertical-align: middle; }
        .gantt-tbl th { background: #1c1917; color: #ffffff; font-size: 8px; text-align: left; }
        .row-cap td { background: #fff7ed; font-weight: bold; color: #9a3412; }
        .row-task td { background: #ffffff; color: #1f2937; }
        .bar-wrap { position: relative; width: 100%; height: 12px; background: #f3f4f6; border-radius: 2px; overflow: hidden; }
        .bar-cap { position: absolute; top: 1px; height: 10px; background: #1e40af; border-radius: 2px; }
        .bar-task { position: absolute; top: 2px; height: 8px; background: #ea580c; border-radius: 2px; }
        .empty-box { padding: 24px; text-align: center; border: 1px dashed #d1d5db; color: #6b7280; font-size: 11px; }
        .scale-bar { width: 100%; border-collapse: collapse; margin-bottom: 2px; font-size: 7.5px; color: #6b7280; }
    </style>
</head>
<body>
    <div class="hdr">
        <table class="hdr-table">
            <tr>
                <td style="width:65%;">
                    <div class="hdr-title">PLANIFICACIÓN / DIAGRAMA DE GANTT — ESTUDIO OBRA Nº {{ $reg['id'] ?? '' }} (Opción {{ $opcion }})</div>
                    <div class="hdr-sub">
                        <strong>Empresa:</strong> {{ $empresa['EMP_NOM'] ?? ($empresa['EMP_NM'] ?? '') }} &nbsp;|&nbsp;
                        <strong>Cliente:</strong> {{ $reg['CL_DENO'] ?? ($reg['PC_NMCL'] ?? '') }} &nbsp;|&nbsp;
                        <strong>Obra:</strong> {{ $reg['PC_OBR'] ?? '-' }} {{ !empty($reg['OB_DEN']) ? ('- ' . $reg['OB_DEN']) : '' }}
                    </div>
                </td>
                <td class="meta" style="width:35%;">
                    @if($min_ts !== null && $max_ts !== null)
                        <strong>Periodo:</strong> {{ gmdate('d/m/Y', $min_ts) }} al {{ gmdate('d/m/Y', $max_ts) }} ({{ $total_dias }} días)<br>
                    @endif
                    <strong>Vista:</strong> {{ $solo_capitulos ? 'Solo Capítulos' : 'Capítulos y Partidas' }} ·
                    {{ $orden_fechas ? 'Orden cronológico' : 'Orden de estudio' }}
                </td>
            </tr>
        </table>
    </div>

    @if(empty($filas) || $min_ts === null || $max_ts === null || $total_dias <= 0)
        <div class="empty-box">
            No existen tareas o partidas con fechas Gantt definidas para la Opción {{ $opcion }}.
        </div>
    @else
        <table class="gantt-tbl">
            <thead>
                <tr>
                    <th style="width:28%;">Capítulo / Partida / Tarea</th>
                    <th style="width:9%; text-align:center;">F. Inicio</th>
                    <th style="width:6%; text-align:right;">Días</th>
                    <th style="width:9%; text-align:center;">F. Fin</th>
                    <th style="width:48%;">
                        Cronograma ({{ gmdate('d/m/Y', $min_ts) }} → {{ gmdate('d/m/Y', $max_ts) }})
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach($filas as $f)
                    @php
                        $offsetDays = max(0, (int) floor(($f['ini_ts'] - $min_ts) / 86400));
                        $leftPct = round(($offsetDays / max(1, $total_dias)) * 100, 2);
                        $widthPct = round(($f['dias'] / max(1, $total_dias)) * 100, 2);
                        if ($leftPct + $widthPct > 100) {
                            $widthPct = max(0.8, 100 - $leftPct);
                        }
                        $widthPct = max(0.8, $widthPct);
                    @endphp
                    <tr class="{{ $f['es_cap'] ? 'row-cap' : 'row-task' }}">
                        <td style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                            {{ $f['es_cap'] ? $f['etiqueta'] : ('   ' . $f['etiqueta']) }}
                        </td>
                        <td style="text-align:center;">{{ $f['ini_str'] }}</td>
                        <td style="text-align:right;">{{ $f['dias'] }}</td>
                        <td style="text-align:center;">{{ $f['fin_str'] }}</td>
                        <td>
                            <div class="bar-wrap">
                                <div class="{{ $f['es_cap'] ? 'bar-cap' : 'bar-task' }}"
                                     style="left:{{ $leftPct }}%; width:{{ $widthPct }}%;"></div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
