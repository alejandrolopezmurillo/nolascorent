@props(['kind', 'value', 'short' => false])
{{-- Status chip: one place for the Spanish/English label and the colour of every state. --}}
@php
    $labels = [
        'lease' => [
            'active' => ['Activo', 'Active', 'is-ok'],
            'draft' => ['Borrador', 'Draft', ''],
            'expired' => ['Vencido', 'Expired', 'is-warn'],
            'terminated' => ['Terminado', 'Terminated', 'is-bad'],
        ],
        'payment' => [
            'paid' => ['Pagado', 'Paid', 'is-ok'],
            'pending' => ['Pendiente', 'Pending', 'is-brand'],
            'partial' => ['Parcial', 'Partial', 'is-warn'],
            'overdue' => ['Vencido', 'Overdue', 'is-bad'],
        ],
        'maintenance' => [
            'open' => ['Abierta', 'Open', 'is-warn'],
            'in_progress' => ['En proceso', 'In progress', 'is-brand'],
            'completed' => ['Resuelta', 'Completed', 'is-ok'],
            'closed' => ['Cerrada', 'Closed', ''],
        ],
        'priority' => [
            'low' => ['Prioridad baja', 'Low priority', ''],
            'medium' => ['Prioridad media', 'Medium priority', 'is-brand'],
            'high' => ['Prioridad alta', 'High priority', 'is-warn'],
            'emergency' => ['Urgente', 'Emergency', 'is-bad'],
        ],
        'property' => [
            'available' => ['Disponible', 'Available', 'is-ok'],
            'occupied' => ['Ocupada', 'Occupied', 'is-brand'],
            'maintenance' => ['En mantenimiento', 'Under maintenance', 'is-warn'],
        ],
    ];

    $shortPriorities = [
        'low' => ['Baja', 'Low'],
        'medium' => ['Media', 'Medium'],
        'high' => ['Alta', 'High'],
        'emergency' => ['Urgente', 'Emergency'],
    ];

    $fallback = ucfirst(str_replace('_', ' ', (string) $value));
    [$spanish, $english, $tone] = $labels[$kind][$value] ?? [$fallback, $fallback, ''];

    if ($short && $kind === 'priority' && isset($shortPriorities[$value])) {
        [$spanish, $english] = $shortPriorities[$value];
    }
@endphp
<span {{ $attributes->class(['nr-chip', $tone]) }}><span x-text="(typeof currentLang !== 'undefined' ? currentLang : (typeof lang !== 'undefined' ? lang : 'es')) === 'en' ? @js($english) : @js($spanish)">{{ $spanish }}</span></span>
