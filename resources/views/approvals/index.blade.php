@extends('layouts.adminlte')

@section('title', 'Approvals - ' . config('app.name'))
@section('page_title', 'Budget Approvals')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Approvals</li>
@endsection

@section('content')
    @php
        $formatMoney = fn ($amount) => '₱' . number_format((float) $amount, 2);
    @endphp

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Budget Approval Workflow</h3>
            <div class="card-tools">
                <a href="{{ route('approvals.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus mr-1"></i> New Approval
                </a>
            </div>
        </div>

        <div class="card-body border-bottom">
            <form method="GET" action="{{ route('approvals.index') }}" class="form-row">
                <div class="form-group col-md-3">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search remarks or budget item..."
                        value="{{ request('search') }}"
                    >
                </div>
                <div class="form-group col-md-2">
                    <select name="agency_id" class="form-control">
                        <option value="">All Agencies</option>
                        @foreach ($agencies as $agency)
                            <option value="{{ $agency->id }}" @selected(request('agency_id') == $agency->id)>
                                {{ $agency->code }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <select name="budget_item_id" class="form-control">
                        <option value="">All Budget Items</option>
                        @foreach ($budgetItems as $item)
                            <option value="{{ $item->id }}" @selected(request('budget_item_id') == $item->id)>
                                {{ $item->agency->code }} - {{ \Illuminate\Support\Str::limit($item->title, 35) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <select name="status" class="form-control">
                        <option value="">All Decisions</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <button type="submit" class="btn btn-secondary btn-block">
                        <i class="fas fa-search mr-1"></i> Filter
                    </button>
                </div>
            </form>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-hover text-nowrap">
                <thead>
                    <tr>
                        <th>Budget Item</th>
                        <th>Agency</th>
                        <th>Amount</th>
                        <th>Decision</th>
                        <th>Approved By</th>
                        <th>Decision Date</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($approvals as $approval)
                        <tr>
                            <td>
                                <a href="{{ route('approvals.show', $approval) }}">{{ $approval->budgetItem->title }}</a>
                            </td>
                            <td>{{ $approval->budgetItem->agency->code }}</td>
                            <td>{{ $formatMoney($approval->budgetItem->approved_amount) }}</td>
                            <td>@include('partials.approval-status-badge', ['status' => $approval->status])</td>
                            <td>{{ $approval->approver->name }}</td>
                            <td>{{ $approval->approved_at->format('M d, Y h:i A') }}</td>
                            <td class="text-right">
                                <a href="{{ route('approvals.show', $approval) }}" class="btn btn-info btn-xs" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('approvals.edit', $approval) }}" class="btn btn-warning btn-xs" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('approvals.destroy', $approval) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this approval record?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-xs" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No approval records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($approvals->hasPages())
            <div class="card-footer clearfix">
                {{ $approvals->links('pagination::bootstrap-4') }}
            </div>
        @endif
    </div>
@endsection
