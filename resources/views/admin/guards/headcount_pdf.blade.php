<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Guard Headcount - {{ $monthName ?? '' }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 6px; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>
    <h3>Guard Biometric Headcount — {{ $monthName ?? '' }}</h3>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Phone</th>
                <th>State</th>
                <th>Captured At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($guards as $i => $guard)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $guard->first_name }} {{ $guard->last_name }}</td>
                    <td>{{ $guard->phone }}</td>
                    <td>{{ optional($guard->assignedState)->name ?? 'N/A' }}</td>
                    <td>{{ optional($guard->fingerprint_captured_at)->toDateTimeString() ?? 'N/A' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
