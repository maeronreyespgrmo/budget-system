@php
    $actionColors = [
        'created' => 'success',
        'updated' => 'info',
        'deleted' => 'danger',
        'login' => 'primary',
        'logout' => 'secondary',
    ];
@endphp

<span class="badge badge-{{ $actionColors[$action] ?? 'light' }}">
    {{ ucfirst($action) }}
</span>
