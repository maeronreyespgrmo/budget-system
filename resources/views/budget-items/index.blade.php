@extends('layouts.adminlte')

@section('title', 'Budget Items - ' . config('app.name'))
@section('page_title', 'Budget Items')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Budget Items</li>
@endsection

@section('content')
    @php
        $formatMoney = fn ($amount) => '₱' . number_format((float) $amount, 2);
    @endphp

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">All Budget Items</h3>
            <div class="card-tools">
                <a href="{{ route('budget-items.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus mr-1"></i> Add Budget Item
                </a>
            </div>
        </div>

        <div class="card-body border-bottom">
            <form method="GET" action="{{ route('budget-items.index') }}" class="form-row">
                <div class="form-group col-md-3">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search title..."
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
                <div class="form-group col-md-2">
                    <select name="fiscal_year_id" class="form-control">
                        <option value="">All Fiscal Years</option>
                        @foreach ($fiscalYears as $fiscalYear)
                            <option value="{{ $fiscalYear->id }}" @selected(request('fiscal_year_id') == $fiscalYear->id)>
                                {{ $fiscalYear->year }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <select name="status" class="form-control">
                        <option value="">All Statuses</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <button type="submit" class="btn btn-secondary">
                        <i class="fas fa-search mr-1"></i> Filter
                    </button>
                    <a href="{{ route('budget-items.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-hover text-nowrap">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Agency</th>
                        <th>Fiscal Year</th>
                        <th>Category</th>
                        <th>Approved</th>
                        <th>Released</th>
                        <th>Remaining</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($budgetItems as $item)
                        <tr>
                            <td>
                                <a href="{{ route('budget-items.show', $item) }}">{{ $item->title }}</a>
                            </td>
                            <td>{{ $item->agency->code }}</td>
                            <td>{{ $item->fiscalYear->year }}</td>
                            <td>{{ $item->category->name }}</td>
                            <td>{{ $formatMoney($item->approved_amount) }}</td>
                            <td>{{ $formatMoney($item->released_amount) }}</td>
                            <td>{{ $formatMoney($item->remaining_amount) }}</td>
                            <td>@include('partials.status-badge', ['status' => $item->status])</td>
                            <td class="text-right">
                                <a href="{{ route('budget-items.show', $item) }}" class="btn btn-info btn-xs" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('budget-items.edit', $item) }}" class="btn btn-warning btn-xs" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('budget-items.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this budget item?');">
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
                            <td colspan="9" class="text-center text-muted py-4">No budget items found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($budgetItems->hasPages())
            <div class="card-footer clearfix">
                {{ $budgetItems->links('pagination::bootstrap-4') }}
            </div>
        @endif
    </div>
@endsection
