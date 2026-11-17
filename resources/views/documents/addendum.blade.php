<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Addendum - Lease #{{ $lease->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; line-height: 1.5; }
        h1 { text-align:center; }
        .header { border-bottom:2px solid #333; padding-bottom:10px; margin-bottom:20px; }
        .section { margin-bottom:15px; }
        .footer { margin-top:30px; font-size:10px; text-align:center; color:#666; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Lease Addendum</h1>
        <p style="text-align:center;">Property: {{ $property->name }} | Tenant: {{ $tenant->full_name }} | Lease #{{ $lease->id }}</p>
    </div>
    <div class="section">
        <p>Date: {{ $generated_at->format('m/d/Y') }}</p>
        <p>This addendum modifies the original lease dated {{ $lease->start_date->format('m/d/Y') }}.</p>
        @if(!empty($data['content']))
            <p>{{ $data['content'] }}</p>
        @else
            <p>No additional content provided.</p>
        @endif
        @if(!empty($data['new_rent']))
            <p><strong>New Monthly Rent:</strong> ${{ number_format($data['new_rent'],2) }}</p>
        @endif
    </div>
    <div class="footer">Generated on {{ $generated_at->format('m/d/Y H:i') }} | {{ $lease->property?->landlord?->brandName('Nolascorent') ?? 'Nolascorent' }}</div>
</body>
</html>
