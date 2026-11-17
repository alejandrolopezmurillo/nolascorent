<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Lease Agreement - {{ $property->name }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; line-height: 1.5; }
        h1 { text-align:center; margin-bottom:20px; }
        .header { border-bottom:2px solid #333; padding-bottom:10px; margin-bottom:20px; }
        .section { margin-bottom:15px; }
        .label { font-weight:bold; }
        table { width:100%; border-collapse:collapse; margin-top:10px; }
        th, td { border:1px solid #ccc; padding:6px; text-align:left; }
        .footer { margin-top:30px; font-size:10px; text-align:center; color:#666; }
        .signature { margin-top:40px; display:flex; justify-content:space-between; }
        .sig-line { border-top:1px solid #000; width:45%; text-align:center; padding-top:5px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Residential Lease Agreement</h1>
        <p style="text-align:center;">Property: {{ $property->name }} - {{ $property->address }}, {{ $property->city }}, {{ $property->state }} {{ $property->zip }}</p>
    </div>

    <div class="section">
        <p><span class="label">Landlord:</span> {{ $lease->property->landlord->name ?? 'N/A' }} ({{ $lease->property->landlord->email ?? '' }})</p>
        <p><span class="label">Tenant:</span> {{ $tenant->full_name }} - {{ $tenant->email }} - {{ $tenant->phone }}</p>
    </div>

    <div class="section">
        <table>
            <tr><th>Lease Start</th><td>{{ $lease->start_date->format('m/d/Y') }}</td><th>Lease End</th><td>{{ $lease->end_date->format('m/d/Y') }}</td></tr>
            <tr><th>Monthly Rent</th><td>${{ number_format($lease->monthly_rent,2) }}</td><th>Security Deposit</th><td>${{ number_format($lease->security_deposit,2) }}</td></tr>
            <tr><th>Late Fee</th><td colspan="3">
                @if($lease->late_fee_type === 'none') No late fee
                @elseif($lease->late_fee_type === 'fixed') ${{ number_format($lease->late_fee_amount,2) }} after {{ $lease->grace_period_days }} days grace
                @elseif($lease->late_fee_type === 'daily') ${{ number_format($lease->late_fee_amount,2) }}/day after {{ $lease->grace_period_days }} days grace
                @else {{ $lease->late_fee_amount }}% of rent after {{ $lease->grace_period_days }} days grace
                @endif
            </td></tr>
        </table>
    </div>

    <div class="section">
        <h3>Terms</h3>
        <p>This agreement is entered on {{ $generated_at->format('m/d/Y') }}. Tenant agrees to pay rent monthly on the due date. Late payments incur fees per contract. Property to be maintained in good condition.</p>
        @if(!empty($data['terms']))
            <p>{{ $data['terms'] }}</p>
        @endif
        @if(!empty($data['notes']))
            <p><em>Notes: {{ $data['notes'] }}</em></p>
        @endif
    </div>

    <div class="signature">
        <div class="sig-line">Landlord Signature</div>
        <div class="sig-line">Tenant Signature</div>
    </div>

    <div class="footer">
        Generated on {{ $generated_at->format('m/d/Y H:i') }} | Document ID: Lease #{{ $lease->id }} | {{ $lease->property?->landlord?->brandName('Nolascorent') ?? 'Nolascorent' }}
    </div>
</body>
</html>
