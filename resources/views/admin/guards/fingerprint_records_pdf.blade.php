<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Fingerprint Records - {{ $monthName }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { border: 1px solid #ccc; padding: 6px; }
        th { background: #f2f2f2; }
        h1 { font-size: 18px; margin-bottom: 0; }
        p { margin: 0; }
    </style>
</head>
<body>
    <h1>Fingerprint Identification Records</h1>
    <p>Month: {{ $monthName }}</p>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Scanned At</th>
                <th>Method</th>
                <th>Guard</th>
                <th>Matched Guard</th>
                <th>Score</th>
                <th>Recorded By</th>
            </tr>
        </thead>
        <tbody>
            @foreach($records as $i => $record)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $record->created_at->toDateTimeString() }}</td>
                    <td>{{ ucfirst($record->method) }}</td>
                    <td>{{ optional($record->scannedGuard)->first_name ? $record->scannedGuard->first_name . ' ' . $record->scannedGuard->last_name : 'N/A' }}</td>
                    <td>{{ optional($record->identifiedGuard)->first_name ? $record->identifiedGuard->first_name . ' ' . $record->identifiedGuard->last_name : 'N/A' }}</td>
                    <td>{{ $record->score ?? '-' }}</td>
                    <td>{{ optional($record->createdBy)->name ?? 'System' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
