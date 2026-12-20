<!DOCTYPE html>
<html>
<head>
    <title>MOU</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 14px;
            line-height: 1.6;
        }
        .title {
            text-align: center;
            font-weight: bold;
            font-size: 18px;
            margin-bottom: 20px;
        }
        .section {
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table, th, td {
            border: 1px solid #000;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        .signature {
            margin-top: 50px;
        }
    </style>
</head>
<body>

<div class="title">MEMORANDUM OF UNDERSTANDING (MOU)</div>

<div class="section">
    This agreement is made between <strong>Marshal Star Security Services</strong> 
    and <strong>{{ $contract->client->name }}</strong>,
    located at {{ $contract->client->address ?? 'N/A' }}.
</div>

<div class="section">
    <strong>Contract Number:</strong> {{ $contract->contract_number }} <br>
    <strong>MOU Date:</strong> {{ \Carbon\Carbon::parse($contract->mou_date)->format('F d, Y') }} <br>
    <strong>Deployment Date:</strong> {{ \Carbon\Carbon::parse($contract->deployment_date)->format('F d, Y') }} <br>
    <strong>Contract Duration:</strong> {{ $contract->duration_months !== null ? $contract->duration_months.' month'.($contract->duration_months === 1 ? '' : 's') : 'N/A' }}
</div>

<div class="section">
    <strong>Personnel Deployment:</strong><br>
    Day Shift: {{ $contract->day_shift }} <br>
    Night Shift: {{ $contract->night_shift }} <br>
    Total Personnel: {{ $contract->total_personnel }}
</div>

<div class="section">
    <strong>Services Breakdown:</strong>

    <table>
        <thead>
            <tr>
                <th>Service</th>
                <th>Qty</th>
                <th>Amount</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($contract->services as $service)
                <tr>
                    <td>{{ $service->type }}</td>
                    <td>{{ $service->qty }}</td>
                    <td>{{ number_format($service->amount, 2) }}</td>
                    <td>{{ number_format($service->total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="section">
    <strong>Total Contract Amount:</strong> ₦{{ number_format($contract->total_contract_amount, 2) }}
</div>

<div class="signature">
    <table>
        <tr>
            <td>
                ___________________________<br>
                For Marshal Star Security
            </td>
            <td>
                ___________________________<br>
                For {{ $contract->client->name }}
            </td>
        </tr>
    </table>
</div>

</body>
</html>