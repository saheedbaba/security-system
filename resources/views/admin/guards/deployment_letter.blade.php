<!DOCTYPE html>
<html>
<head>
    <title>Deployment Letter</title>
    <style>
        body { font-family: DejaVu Sans; }
    </style>
</head>
<body>

    <h2 style="text-align:center;">SECURITY DEPLOYMENT LETTER</h2>

    <p>Date: {{ now()->format('d M Y') }}</p>

    <p>
        This is to inform that <strong>
        {{ $guard->first_name }} {{ $guard->last_name }}
        </strong> has been successfully deployed.
    </p>

    <p><strong>Deployment Location:</strong> {{ $deployment->client?->name }} - {{ $deployment->client->site?->name }}</p>
    <p><strong>Deployment Date:</strong> {{ $deployment->deployment_date }}</p>
    
    <p>
        The officer is expected to resume duty and comply with all operational guidelines.
    </p>

    <br><br>

    <p>__________________________</p>
    <p>Authorized Signatory</p>

</body>
</html>