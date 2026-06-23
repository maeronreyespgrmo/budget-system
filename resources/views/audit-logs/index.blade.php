@extends('layouts.adminlte')

@section('title', 'Audit Logs - ' . config('app.name'))
@section('page_title', 'Audit Logs')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Audit Logs</li>
@endsection

@section('content')
  <div class="card">
        <div class="card-header">
            <h3 class="card-title">System Audit Trail</h3>
        </div>

        <div class="card-body border-bottom">
            <form method="GET" action="{{ route('audit-logs.index') }}" class="form-row">
                <div class="form-group col-md-3">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search user, action, table, record..."
                        value="{{ request('search') }}"
                    >
                </div>
                <div class="form-group col-md-2">
                    <select name="action" class="form-control">
                        <option value="">All Actions</option>
                        @foreach ($actions as $action)
                            <option value="{{ $action }}" @selected(request('action') === $action)>
                                {{ ucfirst($action) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <select name="table_name" class="form-control">
                        <option value="">All Tables</option>
                        @foreach ($tables as $table)
                            <option value="{{ $table }}" @selected(request('table_name') === $table)>
                                {{ str_replace('_', ' ', $table) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <select name="user_id" class="form-control">
                        <option value="">All Users</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected(request('user_id') == $user->id)>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-1">
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}" title="Date from">
                </div>
                <div class="form-group col-md-1">
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}" title="Date to">
                </div>
                <div class="form-group col-md-1">
                    <button type="submit" class="btn btn-secondary btn-block">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Date & Time</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Table</th>
                        <th>Record ID</th>
                        <th>Summary</th>
                        <th class="text-right">Details</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($auditLogs as $log)
                        <tr>
                            <td>{{ $log->created_at->format('M d, Y h:i A') }}</td>
                            <td>{{ $log->user?->name ?? 'System' }}</td>
                            <td>@include('partials.audit-action-badge', ['action' => $log->action])</td>
                            <td>{{ str_replace('_', ' ', $log->table_name) }}</td>
                            <td>{{ $log->record_id ?? '—' }}</td>
                            <td>
                                @if ($log->action === 'login' || $log->action === 'logout')
                                    {{ $log->new_values['email'] ?? '—' }}
                                @elseif ($log->action === 'created')
                                    {{ count($log->new_values ?? []) }} field(s) recorded
                                @elseif ($log->action === 'updated')
                                    {{ count($log->new_values ?? []) }} field(s) changed
                                @elseif ($log->action === 'deleted')
                                    Record removed
                                @else
                                    —
                                @endif
                            </td>
                            <td class="text-right">
                                <a href="{{ route('audit-logs.show', $log) }}" class="btn btn-info btn-xs">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No audit logs found. Activity will appear here as users make changes.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($auditLogs->hasPages())
            <div class="card-footer clearfix">
                {{ $auditLogs->links('pagination::bootstrap-4') }}
            </div>
        @endif
    </div>
@endsection
