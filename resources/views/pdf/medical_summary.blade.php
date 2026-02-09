<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ficha Médica</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #1f2937;
            margin: 0;
            padding: 0;
            line-height: 1.55;
            background: #ffffff;
        }

        .container {
            padding: 36px;
        }

        .header {
            border-bottom: 3px solid #b91c1c;
            padding-bottom: 18px;
            margin-bottom: 32px;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 20px;
            color: #b91c1c;
            text-transform: uppercase;
            letter-spacing: 0.14em;
        }

        .header h2 {
            margin-top: 6px;
            font-size: 12px;
            color: #6b7280;
            font-weight: normal;
            text-transform: uppercase;
            letter-spacing: 0.12em;
        }

        .section {
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 12px;
            color: #991b1b;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            margin-bottom: 12px;
        }

        table.info {
            width: 100%;
            border-collapse: collapse;
        }

        table.info td {
            padding: 10px 12px;
            font-size: 11.5px;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: top;
        }

        table.info td.label {
            width: 32%;
            background: #fff5f5;
            font-weight: bold;
            color: #374151;
        }

        ul.list {
            margin: 0;
            padding-left: 20px;
        }

        ul.list li {
            margin-bottom: 6px;
            font-size: 11.5px;
            color: #374151;
        }

        .group-title {
            margin-top: 14px;
            margin-bottom: 6px;
            font-size: 11px;
            font-weight: bold;
            color: #991b1b;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .footer {
            margin-top: 46px;
            padding-top: 18px;
            border-top: 1px solid #e5e7eb;
        }

        .footer-table {
            width: 100%;
        }

        .footer-table td {
            vertical-align: top;
        }

        .signature {
            text-align: center;
            font-size: 11px;
            color: #374151;
            margin-top: 24px;
        }

        .small {
            font-size: 10px;
            color: #6b7280;
        }
    </style>
</head>

<body>
    <div class="container">

        <div class="header">
            <h1>Hospital Central</h1>
            <h2>Ficha Médica Clínica</h2>
        </div>

        <div class="section">
            <div class="section-title">Datos del Paciente</div>
            <table class="info">
                <tr>
                    <td class="label">Paciente</td>
                    <td>{{ optional($appointment->user)->name }} {{ optional($appointment->user)->apellido }}</td>
                </tr>
                <tr>
                    <td class="label">Cédula</td>
                    <td>{{ optional($appointment->user)->cedula ?? '—' }}</td>
                </tr>
                <tr>
                    <td class="label">Fecha y Hora</td>
                    <td>{{ optional($appointment->date)->format('d/m/Y') }} {{ $appointment->hour }}</td>
                </tr>
                <tr>
                    <td class="label">Sala</td>
                    <td>{{ optional($appointment->room)->room_number ?? '—' }}</td>
                </tr>
            </table>
        </div>

        <div class="section">
            <div class="section-title">Profesional Tratante</div>
            <table class="info">
                <tr>
                    <td class="label">Médico</td>
                    <td>{{ optional($appointment->doctor)->name }} {{ optional($appointment->doctor)->apellido }}</td>
                </tr>
                <tr>
                    <td class="label">Especialidad</td>
                    <td>{{ optional($appointment->doctor)->specialty ?? '—' }}</td>
                </tr>
                <tr>
                    <td class="label">Nivel de Triaje</td>
                    <td>{{ $record->triage_label ?? 'No especificado' }}</td>
                </tr>
            </table>
        </div>

        <div class="section">
            <div class="section-title">Diagnóstico Clínico</div>
            <ul class="list">
                @forelse ($record->diagnosis ?? [] as $diagnosis)
                    <li>{{ $diagnosis }}</li>
                @empty
                    <li>No se registran diagnósticos.</li>
                @endforelse
            </ul>
        </div>

        <div class="section">
            <div class="section-title">Prescripción Médica</div>

            @forelse ($record->medications ?? [] as $group => $items)
                <div class="group-title">{{ $group }}</div>
                <ul class="list">
                    @foreach($items as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            @empty
                <ul class="list">
                    <li>No se prescribieron medicamentos.</li>
                </ul>
            @endforelse
        </div>

        <div class="footer">
            <table class="footer-table">
                <tr>
                    <td style="width: 50%; text-align: center;">
                        {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(90)->generate(
    json_encode([
        'appointment_id' => $appointment->id,
        'patient' => optional($appointment->user)->cedula,
        'date' => $appointment->date,
        'doctor' => optional($appointment->doctor)->id,
    ])
) !!}
                        <div class="small">Documento Clínico • ID {{ $appointment->id }}</div>
                    </td>
                    <td style="width: 50%;">
                        <div class="signature">
                            ___________________________<br>
                            Firma Digital Institucional<br>
                            <span class="small">Hospital Central</span>
                        </div>
                    </td>
                </tr>
            </table>
        </div>

    </div>
</body>

</html>