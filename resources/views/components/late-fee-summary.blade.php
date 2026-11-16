@props(['lease'])
{{-- The lease's late fee rule in plain words, in Spanish and English. --}}
@php
    $amount = (float) ($lease->late_fee_amount ?? 0);
    $grace = (int) ($lease->grace_period_days ?? 0);
    $extraRules = max(0, count($lease->late_fee_rules ?? []) - 1);

    [$whenEs, $whenEn] = $grace > 0
        ? ["tras {$grace} ".($grace === 1 ? 'día' : 'días').' de gracia', "after {$grace} grace ".($grace === 1 ? 'day' : 'days')]
        : ['desde el vencimiento', 'from the due date'];

    [$spanish, $english] = match ($lease->late_fee_type) {
        'fixed' => ['$'.number_format($amount, 2).' fijos '.$whenEs, '$'.number_format($amount, 2).' flat '.$whenEn],
        'daily' => ['$'.number_format($amount, 2).' por día '.$whenEs, '$'.number_format($amount, 2).' per day '.$whenEn],
        'percentage' => [rtrim(rtrim(number_format($amount, 2), '0'), '.').'% de la renta '.$whenEs, rtrim(rtrim(number_format($amount, 2), '0'), '.').'% of rent '.$whenEn],
        default => ['Sin recargo por mora', 'No late fee'],
    };

    if ($extraRules > 0) {
        $spanish .= " (+{$extraRules} ".($extraRules === 1 ? 'regla' : 'reglas').')';
        $english .= " (+{$extraRules} ".($extraRules === 1 ? 'rule' : 'rules').')';
    }
@endphp
<span {{ $attributes }} x-text="(typeof currentLang !== 'undefined' ? currentLang : (typeof lang !== 'undefined' ? lang : 'es')) === 'en' ? @js($english) : @js($spanish)">{{ $spanish }}</span>
