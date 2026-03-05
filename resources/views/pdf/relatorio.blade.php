<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1e293b;
            background: #fff;
            padding: 20px;
        }

        h1 {
            font-size: 18px;
            font-weight: 700;
            color: #0a0f1e;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 24px;
            border-bottom: 2px solid #00B4D8;
            padding-bottom: 12px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .logo-icon {
            width: 32px;
            height: 32px;
            background: #00B4D8;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 16px;
        }

        .logo-name {
            font-size: 20px;
            font-weight: 800;
            color: #0a0f1e;
        }

        .logo-name span {
            color: #00B4D8;
        }

        .meta {
            text-align: right;
            font-size: 10px;
            color: #64748b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        th {
            background: #0a0f1e;
            color: #fff;
            padding: 8px 10px;
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 7px 10px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 11px;
        }

        tr:nth-child(even) td {
            background: #f8fafc;
        }

        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 99px;
            font-size: 10px;
            font-weight: 600;
        }

        .badge-normal {
            background: #dcfce7;
            color: #16a34a;
        }

        .badge-alto {
            background: #fef3c7;
            color: #d97706;
        }

        .badge-muitoalto {
            background: #fee2e2;
            color: #dc2626;
        }

        .badge-na {
            background: #f1f5f9;
            color: #94a3b8;
        }

        .footer {
            margin-top: 24px;
            text-align: center;
            font-size: 10px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 10px;
        }

        .summary {
            display: flex;
            gap: 16px;
            margin-bottom: 20px;
        }

        .summary-box {
            flex: 1;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 10px 14px;
        }

        .summary-box .lbl {
            font-size: 10px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .summary-box .val {
            font-size: 18px;
            font-weight: 700;
            color: #0a0f1e;
            margin-top: 2px;
        }

        .summary-box .unit {
            font-size: 12px;
            font-weight: 400;
            color: #64748b;
        }
    </style>
</head>

<body>

    <div class="header">
        <div class="logo">
            <div class="logo-icon">💧</div>
            <div class="logo-name">Agua<span>Track</span></div>
        </div>
        <div class="meta">
            <div><strong>Usuário:</strong> {{ $user->name }}</div>
            <div><strong>Gerado em:</strong> {{ now()->format('d/m/Y H:i') }}</div>
            <div><strong>Total de registros:</strong> {{ $leituras->count() }}</div>
        </div>
    </div>

    <h1>Relatório de Consumo de Água</h1>

    @if($leituras->count() > 0)
        @php
            $total = $leituras->sum('consumo');
            $media = $leituras->whereNotNull('consumo')->avg('consumo');
            $max = $leituras->max('consumo');
        @endphp
        <div class="summary" style="margin-top:16px;">
            <div class="summary-box">
                <div class="lbl">Total consumido</div>
                <div class="val">{{ number_format($total, 3) }} <span class="unit">m³</span></div>
            </div>
            <div class="summary-box">
                <div class="lbl">Média por leitura</div>
                <div class="val">{{ number_format($media, 3) }} <span class="unit">m³</span></div>
            </div>
            <div class="summary-box">
                <div class="lbl">Maior consumo</div>
                <div class="val">{{ number_format($max, 3) }} <span class="unit">m³</span></div>
            </div>
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Data</th>
                <th>Leitura (m³)</th>
                <th>Consumo (m³)</th>
                <th>Mês Ref.</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($leituras as $i => $l)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $l->data->format('d/m/Y') }}</td>
                    <td><strong>{{ number_format($l->leitura, 3) }}</strong></td>
                    <td>{{ $l->consumo !== null ? number_format($l->consumo, 3) : '—' }}</td>
                    <td>{{ $l->mes_ref ?? '—' }}</td>
                    <td>
                        @if($l->status === 'Normal')
                            <span class="badge badge-normal">🟢 Normal</span>
                        @elseif($l->status === 'Alto')
                            <span class="badge badge-alto">🟡 Alto</span>
                        @elseif($l->status === 'Muito Alto')
                            <span class="badge badge-muitoalto">🔴 Muito Alto</span>
                        @else
                            <span class="badge badge-na">—</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center; color:#94a3b8; padding:20px;">Nenhuma leitura encontrada.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        AguaTrack · Relatório gerado automaticamente · {{ now()->format('d/m/Y H:i:s') }}
    </div>
</body>

</html>