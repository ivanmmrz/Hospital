<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Factura {{ $invoiceNumber }}</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #1f2937;
            margin: 0;
            padding: 0;
            line-height: 1.5;
        }

        .container {
            padding: 32px;
        }

        .header {
            border-bottom: 2px solid #b91c1c;
            padding-bottom: 16px;
            margin-bottom: 28px;
        }

        .header-table {
            width: 100%;
        }

        .header-table td {
            vertical-align: top;
        }

        .company {
            font-size: 18px;
            font-weight: bold;
            color: #b91c1c;
            margin-bottom: 4px;
        }

        .company small {
            display: block;
            font-size: 11px;
            font-weight: normal;
            color: #6b7280;
            margin-top: 2px;
        }

        .invoice-info {
            text-align: right;
            font-size: 11px;
            color: #374151;
            line-height: 1.6;
        }

        .invoice-info strong {
            font-size: 14px;
            letter-spacing: 0.12em;
            color: #991b1b;
        }

        .client {
            margin-bottom: 28px;
        }

        .client h3 {
            font-size: 12px;
            margin-bottom: 8px;
            color: #991b1b;
            text-transform: uppercase;
            letter-spacing: 0.12em;
        }

        .client p {
            margin: 3px 0;
            font-size: 11px;
            color: #374151;
        }

        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 28px;
        }

        table.items th {
            background-color: #fff5f5;
            color: #991b1b;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            padding: 8px;
            border-bottom: 1px solid #fca5a5;
        }

        table.items td {
            padding: 9px 8px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 11px;
            color: #374151;
        }

        table.items th.right,
        table.items td.right {
            text-align: right;
        }

        table.items th.center,
        table.items td.center {
            text-align: center;
        }

        .totals-table {
            width: 42%;
            float: right;
            border-collapse: collapse;
            margin-top: 8px;
        }

        .totals-table td {
            padding: 6px;
            font-size: 11px;
        }

        .totals-table .label {
            text-align: right;
            color: #374151;
        }

        .totals-table .value {
            text-align: right;
            font-weight: bold;
            color: #111827;
        }

        .totals-table .grand {
            font-size: 14px;
            color: #991b1b;
            border-top: 2px solid #991b1b;
            padding-top: 8px;
        }

        .footer {
            margin-top: 48px;
            padding-top: 12px;
            border-top: 1px solid #e5e7eb;
            font-size: 10px;
            color: #6b7280;
            text-align: center;
        }

        .clear {
            clear: both;
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="header">
            <table class="header-table">
                <tr>
                    <td>
                        <div class="company">
                            Centro Médico Angelstone
                            <small>Sistema de Gestión Médica</small>
                            <small>Dirección: Av. Francisco de Orellana N° 555,</small>
                            <small>Tel: +593 202-555-0198</small>
                        </div>
                    </td>
                    <td class="invoice-info">
                        <strong>FACTURA</strong><br>
                        Nº {{ $invoiceNumber }}<br>
                        Fecha: {{ now()->format('d/m/Y') }}<br>
                        Hora: {{ now()->format('H:i') }}
                    </td>
                </tr>
            </table>
        </div>

        <div class="client">
            <h3>Datos del cliente</h3>
            <p><strong>Nombre:</strong> {{ $user->name }} {{ $user->apellido }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>ID Cliente:</strong> {{ $user->id }}</p>
        </div>

        <table class="items">
            <thead>
                <tr>
                    <th>Medicamento</th>
                    <th class="center">Dosis</th>
                    <th class="center">Cantidad</th>
                    <th class="right">Precio</th>
                    <th class="right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cart as $item)
                    <tr>
                        <td>{{ $item['name'] }}</td>
                        <td class="center">{{ $item['dosage'] ?? '-' }}</td>
                        <td class="center">{{ $item['quantity'] }}</td>
                        <td class="right">${{ number_format($item['price'], 2) }}</td>
                        <td class="right">
                            ${{ number_format($item['price'] * $item['quantity'], 2) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totals">
            <table class="totals-table">
                <tr>
                    <td class="label">Subtotal:</td>
                    <td class="value">${{ number_format($subtotal, 2) }}</td>
                </tr>
                <tr>
                    <td class="label">IVA (16%):</td>
                    <td class="value">${{ number_format($iva, 2) }}</td>
                </tr>
                <tr>
                    <td class="label">Envío:</td>
                    <td class="value">${{ number_format($shipping, 2) }}</td>
                </tr>
                <tr>
                    <td class="label grand">TOTAL:</td>
                    <td class="value grand">${{ number_format($total, 2) }}</td>
                </tr>
            </table>
            <div class="clear"></div>
        </div>

        <div class="footer">
            <p>
                Esta factura es una representación digital generada automáticamente por el sistema.
            </p>
            <p>
                Gracias por confiar en nuestro servicio de farmacia.
            </p>
        </div>

    </div>

</body>

</html>