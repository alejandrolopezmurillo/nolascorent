<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Notice - Lease #{{ $lease->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; line-height: 1.5; }
        h1 { text-align:center; }
        .header { border-bottom:2px solid #333; padding-bottom:10px; margin-bottom:20px; }
        .section { margin-bottom:15px; }
        .footer { margin-top:30px; font-size:10px; text-align:center; color:#666; }
        .notice-box { border:1px solid #e53e3e; background:#fff5f5; padding:15px; margin-top:15px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Notice to Tenant</h1>
        <p style="text-align:center;">Property: {{ $property->name }} | Tenant: {{ $tenant->full_name }}</p>
    </div>
    <div class="section">
        <p>Date: {{ $generated_at->format('m/d/Y') }}</p>
        <p>Dear {{ $tenant->full_name }},</p>
        <div class="notice-box">
            @if(!empty($data['message']))
                <p>{{ $data['message'] }}</p>
            @else
                <p>This is an official notice regarding your lease #{{ $lease->id }} for {{ $property->address }}.</p>
            @endif
            @if(!empty($data['due_amount']))
                <p><strong>Amount Due:</strong> ${{ number_format($data['due_amount'],2) }}</p>
            @endif
            @if(!empty($data['due_date']))
                <p><strong>Due Date:</strong> {{ $data['due_date'] }}</p>
            @endif
        </div>
        <p>Please contact management with any questions.</p>
    </div>
    <div class="footer">Generated on {{ $generated_at->format('m/d/Y H:i') }} | {{ $lease->property?->landlord?->brandName('Nolascorent') ?? 'Nolascorent' }}</div>
</body>
</html>
