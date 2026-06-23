@php
    $typeColors = [
        'allotment' => 'primary',
        'obligation' => 'warning',
        'disbursement' => 'success',
    ];
@endphp

<span class="badge badge-{{ $typeColors[$type] ?? 'secondary' }}">
    {{ ucfirst($type) }}
</span>
