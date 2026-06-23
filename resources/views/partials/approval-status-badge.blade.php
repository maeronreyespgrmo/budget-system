@php
    $statusColors = [
        'approved' => 'success',
        'rejected' => 'danger',
        'returned' => 'warning',
    ];
@endphp

<span class="badge badge-{{ $statusColors[$status] ?? 'secondary' }}">
    {{ ucfirst($status) }}
</span>
