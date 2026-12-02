<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Estudio Obra {{ $reg['id'] }} - Opción {{ $opcion }}</title>
    <style>
        @page { margin: 22mm 14mm 20mm 14mm; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 9.5pt; color: #1c1917; line-height: 1.35; }
        .hdr-table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        .hdr-table td { vertical-align: top; }
        .logo-img { max-height: 55px; max-width: 190px; }
        .doc-title { font-size: 14pt; font-weight: bold; color: #ea580c; margin: 0 0 4px 0; }
        .box { border: 1px solid #d6d3d1; border-radius: 4px; padding: 8px 10px; background: #fafaf9; }
        .small { font-size: 8pt; color: #57534e; }
        table.lines { width: 100%; border-collapse: collapse; margin-top: 8px; }
        table.lines th { background: #292524; color: #fff; font-size: 8.5pt; padding: 5px 6px; text-align: left; }
        table.lines td { padding: 4px 6px; border-bottom: 1px solid #e7e5e4; vertical-align: top; font-size: 8.8pt; }
        .num { text-align: right; white-space: nowrap; }
        .cap-row td { background: #78716c; color: #ffffff; font-weight: bold; font-size: 9.5pt; padding: 5px 6px; }
        .sub-row td { background: #ececec; color: #1c1917; font-weight: bold; font-style: italic; font-size: 8.8pt; }
        .pt-title { font-weight: bold; }
        .desc-ext { font-size: 8.2pt; color: #44403c; margin-top: 2px; white-space: pre-line; }
        .sub-tbl { width: 96%; margin: 4px 0 4px 14px; border-collapse: collapse; font-size: 7.8pt; color: #44403c; }
        .sub-tbl th { background: #f5f5f4; color: #292524; border-bottom: 1px solid #a8a29e; padding: 2px 4px; font-size: 7.5pt; }
        .sub-tbl td { border-bottom: 1px dashed #e7e5e4; padding: 2px 4px; }
        .tot-wrap { margin-top: 14px; page-break-inside: avoid; }
        table.tots { width: 52%; margin-left: auto; border-collapse: collapse; font-size: 9pt; }
        table.tots td, table.tots th { border: 1px solid #d6d3d1; padding: 4px 8px; }
        table.tots th { background: #f5f5f4; text-align: left; }
        .tot-final { background: #fff7ed; font-weight: bold; font-size: 10.5pt; color: #9a3412; }
        .page-break { page-break-after: always; }
        .footer-reg { margin-top: 16px; border-top: 1px solid #d6d3d1; padding-top: 6px; font-size: 7.5pt; color: #78716c; text-align: center; }
    </style>
</head>
<body>
@php
    $dec = 2;
    $fmt = function($n) use ($dec) { return number_format((float)$n, $dec, ',', '.') . ' €'; };
    $tituloDoc = !empty($opts['imprimir_proforma']) ? 'Proforma Nº' : 'Estudio / Presupuesto Nº';
    $dscTxt = trim((string)($reg['PC_DSC' . $suf . '_TXT'] ?? ''));
    $obsTxt = trim((string)($reg['PC_OBS' . $suf . '_TXT'] ?? ''));
    $logoPath = public_path('images/logo-1.png');
@endphp

<table class="hdr-table">
    <tr>
        <td style="width:52%;">
            @if(empty($opts['imprimir_sin_logo']) && file_exists($logoPath))
                <img src="{{ $logoPath }}" class="logo-img" alt="Logo"><br>
            @endif
            <strong>{{ $empresa['P_NME'] ?? '' }}</strong><br>
            <span class="small">
                {{ $empresa['P_DOM'] ?? '' }} · {{ $empresa['P_CDP'] ?? '' }} {{ $empresa['P_POB'] ?? '' }} ({{ $empresa['P_PRV'] ?? '' }})<br>
                Tel: {{ $empresa['P_TEL'] ?? '' }} · {{ $empresa['P_MAIL'] ?? '' }}
            </span>
        </td>
        <td style="width:48%;">
            <div class="box">
                <div class="doc-title">{{ $tituloDoc }} {{ $reg['id'] }} <small style="color:#57534e; font-size:9pt;">(Opción {{ $opcion }}@if(!empty($reg['PC_REV'])) · Rev. {{ $reg['PC_REV'] }}@endif)</small></div>
                <div><strong>Fecha:</strong> {{ $reg['PC_FEC'] ?? '' }} @if(!empty($reg['PC_FVT'])) · <strong>Validez:</strong> {{ $reg['PC_FVT'] }} @endif</div>
                <hr style="border:0; border-top:1px solid #d6d3d1; margin:5px 0;">
                <strong>{{ $cliDatos['DENO'] ?? '' }}</strong><br>
                @if(!empty($cliDatos['CIF']))<span class="small">CIF/NIF: {{ $cliDatos['CIF'] }}</span><br>@endif
                <span class="small">{{ $cliDatos['DOM'] ?? '' }}<br>{{ $cliDatos['CDP'] ?? '' }} - {{ $cliDatos['POB'] ?? '' }} ({{ $cliDatos['PROV'] ?? '' }})</span>
                @if(!empty($reg['PC_ATEN']))<br><span class="small"><strong>Atención de:</strong> {{ $reg['PC_ATEN'] }}</span>@endif
            </div>
        </td>
    </tr>
</table>

@if($dscTxt !== '')
    <div class="box" style="margin-bottom:8px; background:#fff7ed; border-color:#fed7aa;">
        <strong>Obra / Estudio:</strong> {{ $dscTxt }}
        @if(!empty($reg['PC_UBIC'])) <span class="small"> · Ubicación: {{ $reg['PC_UBIC'] }}</span> @endif
    </div>
@endif

<table class="lines">
    <thead>
        <tr>
            <th style="width:65px;">Orden</th>
            <th>Descripción / Partida</th>
            <th class="num" style="width:75px;">Cantidad</th>
            <th class="num" style="width:85px;">Precio</th>
            <th class="num" style="width:95px;">Importe</th>
        </tr>
    </thead>
    <tbody>
        @php
            $capAnt = null;
            $subMostrados = [];
        @endphp
        @foreach($lnaImp as $ln)
            @php
                $cap = (string)($ln[5] ?? '');
                $nlinea = (string)($ln[12] ?? '');
                $numCap = explode('.', $nlinea)[0] ?? '01';
                $uds = (float)($ln[1] ?? 0);
                $pvp = (float)($ln[2] ?? 0);
                $dto = (float)($ln[3] ?? 0);
                $netoU = round($pvp - $pvp * $dto / 100, 5);
                $impo = round($uds * $netoU, 2);
                $cda = (string)($ln[0] ?? '');
                $deno = trim((string)($ln[8] ?? '')) ?: ($artDenos[$cda]['AR_DENO'] ?? $cda);
                $fmv = trim((string)($ln[22] ?? '')) ?: ($artDenos[$cda]['AR_FMV'] ?? '');
            @endphp

            @if($capAnt !== $cap)
                @php $capAnt = $cap; @endphp
                <tr class="cap-row">
                    <td>{{ $numCap }}</td>
                    <td colspan="3">{{ $numCap }} - {{ $capDenos[$cap] ?? $cap }}</td>
                    <td class="num">
                        @if(!empty($opts['valorar_capitulos']))
                            {{ $fmt($capTotales[$cap] ?? 0) }}
                        @endif
                    </td>
                </tr>
            @endif

            @foreach($ln['_subs'] as $sb)
                @php
                    $sbId = (string)($sb[0] ?? '');
                    $sbKey = $cap . '|' . $sbId;
                @endphp
                @if($sbId !== '' && empty($subMostrados[$sbKey]))
                    @php $subMostrados[$sbKey] = true; @endphp
                    <tr class="sub-row">
                        <td></td>
                        <td colspan="3">{{ $sb[3] ?? '' }} - {{ ltrim((string)($sb[2] ?? ''), '|-') }}</td>
                        <td class="num">
                            @if(!empty($opts['valorar_capitulos']))
                                {{ $fmt($subTotales[$sbKey] ?? 0) }}
                            @endif
                        </td>
                    </tr>
                @endif
            @endforeach

            <tr>
                <td class="pt-title">{{ $nlinea }}</td>
                <td>
                    <div class="pt-title">@if($fmv !== '')<span class="small">[{{ $fmv }}]</span> @endif{{ $deno }}</div>
                    @if(!empty($opts['imprimir_desc_ext']) && !empty($ln[6]))
                        @php
                            $dRaw = explode('|', (string)$ln[6])[0];
                            $dArr = json_decode($dRaw, true);
                            $dPrint = is_array($dArr) ? implode("\n", $dArr) : str_replace('//', "\n", $dRaw);
                        @endphp
                        @if(trim($dPrint) !== '')
                            <div class="desc-ext">{{ trim($dPrint) }}</div>
                        @endif
                    @endif

                    @if(!empty($opts['imprimir_unitarios']) && !empty($ln[7]))
                        <table class="sub-tbl">
                            <thead><tr><th>Unitario</th><th class="num">Uds.</th><th class="num">PVP</th></tr></thead>
                            <tbody>
                                @foreach(explode('//', (string)$ln[7]) as $uRaw)
                                    @if(trim($uRaw) !== '')
                                        @php $uf = explode('|', $uRaw); @endphp
                                        <tr>
                                            <td>{{ ($uf[9] ?? '') ?: ($uf[0] ?? '') }}</td>
                                            <td class="num">{{ number_format((float)($uf[2] ?? 0), 2, ',', '.') }}</td>
                                            <td class="num">{{ $opts['valorar_presupuesto'] ? $fmt($uf[5] ?? 0) : '' }}</td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    @endif

                    @if(!empty($opts['imprimir_mediciones']) && !empty($ln[13]))
                        @php $meds = json_decode((string)$ln[13], true); @endphp
                        @if(is_array($meds) && count($meds) > 0)
                            <table class="sub-tbl">
                                <thead><tr><th>Medición</th><th class="num">Uds</th><th class="num">Larg</th><th class="num">Ancho</th><th class="num">Alto</th><th class="num">Parcial</th></tr></thead>
                                <tbody>
                                    @foreach($meds as $m)
                                        <tr>
                                            <td>{{ $m[0] ?? '' }}</td>
                                            <td class="num">{{ number_format((float)($m[1] ?? 0), 2, ',', '.') }}</td>
                                            <td class="num">{{ number_format((float)($m[2] ?? 0), 2, ',', '.') }}</td>
                                            <td class="num">{{ number_format((float)($m[3] ?? 0), 2, ',', '.') }}</td>
                                            <td class="num">{{ number_format((float)($m[4] ?? 0), 2, ',', '.') }}</td>
                                            <td class="num">{{ number_format((float)($m[5] ?? 0), 2, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    @endif
                </td>
                <td class="num">@if(!empty($opts['imprimir_unidades'])) {{ number_format($uds, 2, ',', '.') }} @endif</td>
                <td class="num">@if(!empty($opts['imprimir_unidades']) && !empty($opts['valorar_presupuesto'])) {{ $fmt($netoU) }} @endif</td>
                <td class="num pt-title">@if(!empty($opts['imprimir_unidades']) && !empty($opts['valorar_presupuesto'])) {{ $fmt($impo) }} @endif</td>
            </tr>
        @endforeach
    </tbody>
</table>

@if(!empty($opts['imprimir_capitulos']) && count($capTotales) > 0)
    <div class="tot-wrap">
        <strong style="font-size:10pt;">Resumen de Capítulos</strong>
        <table class="lines" style="margin-top:4px;">
            <thead><tr><th>Capítulo</th><th class="num">Importe</th></tr></thead>
            <tbody>
                @foreach($capTotales as $cId => $cTot)
                    <tr>
                        <td>{{ $cId }} - {{ $capDenos[$cId] ?? $cId }}</td>
                        <td class="num">{{ !empty($opts['valorar_capitulos']) ? $fmt($cTot) : '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

@if(!empty($opts['imprimir_totales']))
    <div class="tot-wrap">
        <table class="tots">
            @php
                $bru = (float)($reg['PC_BRU' . $suf] ?? 0);
                $dtg = (float)($reg['PC_DTG' . $suf] ?? 0);
                $tdg = (float)($reg['PC_TDG' . $suf] ?? 0);
                $dtp = (float)($reg['PC_DTP' . $suf] ?? 0);
                $tpp = (float)($reg['PC_TPP' . $suf] ?? 0);
                $neto = (float)($reg['PC_NETO' . $suf] ?? 0);
                $impu = (float)($reg['PC_IMPU' . $suf] ?? 0);
                $ttt = !empty($opts['imprimir_sin_iva']) ? $neto : (float)($reg['PC_TTT' . $suf] ?? 0);
                $bas = $reg['PC_BAS' . $suf] ?? [];
            @endphp
            @if($dtg != 0 || $dtp != 0)
                <tr><th>Importe Bruto</th><td class="num">{{ $fmt($bru) }}</td></tr>
                @if($dtg != 0)<tr><th>{{ $dtg }}% Dto. Gral.</th><td class="num">-{{ $fmt($tdg) }}</td></tr>@endif
                @if($dtp != 0)<tr><th>{{ $dtp }}% Dto. P.P.</th><td class="num">-{{ $fmt($tpp) }}</td></tr>@endif
            @endif
            @if(is_array($cind) && count($cind) >= 6)
                @if((float)($cind[3][0] ?? 0) != 0)<tr><th>{{ $cind[3][0] }}% Gastos Generales</th><td class="num">{{ $fmt($cind[3][1] ?? 0) }}</td></tr>@endif
                @if((float)($cind[4][0] ?? 0) != 0)<tr><th>{{ $cind[4][0] }}% Beneficio Industrial</th><td class="num">{{ $fmt($cind[4][1] ?? 0) }}</td></tr>@endif
                @if((float)($cind[5][0] ?? 0) != 0)<tr><th>{{ $cind[5][0] }}% Baja Adjudicación</th><td class="num">{{ $fmt($cind[5][1] ?? 0) }}</td></tr>@endif
            @endif
            <tr><th>Total Neto</th><td class="num">{{ $fmt($neto) }}</td></tr>
            @if(empty($opts['imprimir_sin_iva']))
                @foreach($bas as $b)
                    @php $pIva = $ivTable[$b[1] ?? 0][0] ?? 0; @endphp
                    <tr>
                        <th>Base {{ $fmt($b[0] ?? 0) }} · IVA {{ $pIva }}%</th>
                        <td class="num">{{ $fmt(($b[2] ?? 0) + ($b[3] ?? 0)) }}</td>
                    </tr>
                @endforeach
            @endif
            <tr class="tot-final">
                <th>TOTAL {{ strtoupper($tituloDoc) }} {{ $reg['id'] }} ({{ $opcion }})</th>
                <td class="num">{{ $fmt($ttt) }}</td>
            </tr>
        </table>
    </div>
@endif

@if($obsTxt !== '')
    <div class="box" style="margin-top:12px;">
        <strong>Observaciones:</strong><br>
        <span style="white-space:pre-line;">{{ $obsTxt }}</span>
    </div>
@endif

@if(!empty($opts['imprimir_cond_gen']) && trim((string)$anexoCond) !== '')
    <div class="page-break"></div>
    <h3>Condiciones Generales</h3>
    <div class="small" style="white-space:pre-line;">{{ $anexoCond }}</div>
@endif

@if(!empty($empresa['P_REG']))
    <div class="footer-reg">{{ $empresa['P_REG'] }}</div>
@endif
</body>
</html>
