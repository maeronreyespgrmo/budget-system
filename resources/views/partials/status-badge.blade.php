@php
    $statusColors = [
        'draft' => 'secondary',
        'submitted' => 'info',
        'approved' => 'success',
        'rejected' => 'danger',
    ];
@endphp

<span class="badge badge-{{ $statusColors[$status] ?? 'light' }}">
    {{ ucfirst($status) }}
</span>
