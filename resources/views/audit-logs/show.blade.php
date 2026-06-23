@extends('layouts.adminlte')

@section('title', 'Audit Log #' . $auditLog->id . ' - ' . config('app.name'))
@section('page_title', 'Audit Log Details')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('audit-logs.index') }}">Audit Logs</a></li>
    <li class="breadcrumb-item active">Log #{{ $auditLog->id }}</li>
@endsection

@section('content')
    @php
        $formatValue = function ($value) {
            if (is_array($value)) {
                return json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            }

            if (is_bool($value)) {
                return $value ? 'true' : 'false';
            }

            if ($value === null) {
                return '—';
            }

            return (string) $value;
        };

        $oldValues = $auditLog->old_values ?? [];
        $newValues = $auditLog->new_values ?? [];
        $fields = array_unique(array_merge(array_keys($oldValues), array_keys($newValues)));
    @endphp

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Audit Entry #{{ $auditLog->id }}</h3>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-4">Action</dt>
                        <dd class="col-sm-8">@include('partials.audit-action-badge', ['action' => $auditLog->action])</dd>

                        <dt class="col-sm-4">User</dt>
                        <dd class="col-sm-8">
                            @if ($auditLog->user)
                                <a href="{{ route('users.show', $auditLog->user) }}">{{ $auditLog->user->name }}</a>
                            @else
                                System
                            @endif
                        </dd>

                        <dt class="col-sm-4">Table</dt>
                        <dd class="col-sm-8">{{ str_replace('_', ' ', $auditLog->table_name) }}</dd>

                        <dt class="col-sm-4">Record ID</dt>
                        <dd class="col-sm-8">{{ $auditLog->record_id ?? '—' }}</dd>

                        <dt class="col-sm-4">Timestamp</dt>
                        <dd class="col-sm-8">{{ $auditLog->created_at->format('F d, Y h:i A') }}</dd>
                    </dl>
                </div>
            </div>

            @if ($fields !== [])
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Changed Values</h3>
                    </div>
                    <div class="card-body table-responsive p-0">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Field</th>
                                    <th>Old Value</th>
                                    <th>New Value</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($fields as $field)
                                    <tr>
                                        <td><code>{{ $field }}</code></td>
                                        <td class="text-muted">{{ $formatValue($oldValues[$field] ?? null) }}</td>
                                        <td>{{ $formatValue($newValues[$field] ?? null) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @elseif ($auditLog->action === 'login' || $auditLog->action === 'logout')
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Session Details</h3>
                    </div>
                    <div class="card-body table-responsive p-0">
                        <table class="table table-striped mb-0">
                            <tbody>
                                @foreach ($newValues as $field => $value)
                                    <tr>
                                        <td><code>{{ $field }}</code></td>
                                        <td>{{ $formatValue($value) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-md-4">
            <div class="callout callout-info">
                <h5>Compliance Note</h5>
                <p class="mb-0">Audit logs are read-only and retained for government accountability and traceability.</p>
            </div>

            <div class="card card-outline card-secondary">
                <div class="card-header">
                    <h3 class="card-title">Quick Info</h3>
                </div>
                <div class="card-body">
                    <p class="mb-2"><strong>Action:</strong> {{ ucfirst($auditLog->action) }}</p>
                    <p class="mb-2"><strong>Module:</strong> {{ ucwords(str_replace('_', ' ', $auditLog->table_name)) }}</p>
                    <p class="mb-0"><strong>Fields affected:</strong> {{ count($fields) ?: count($newValues) }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
