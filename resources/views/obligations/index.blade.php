@extends('layouts.adminlte')

@section('title', 'Obligations - ' . config('app.name'))
@section('page_title', 'Obligations')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Obligations</li>
@endsection

@section('content')
    @php
        $formatMoney = fn ($amount) => '₱' . number_format((float) $amount, 2);
    @endphp

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">All Obligations</h3>
            <div class="card-tools">
                <a href="{{ route('obligations.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus mr-1"></i> Add Obligation
                </a>
            </div>
        </div>

        <div class="card-body border-bottom">
            <form method="GET" action="{{ route('obligations.index') }}" class="form-row">
                <div class="form-group col-md-4">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search description or budget item..."
                        value="{{ request('search') }}"
                    >
                </div>
                <div class="form-group col-md-3">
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
                                {{ $item->agency->code }} - {{ \Illuminate\Support\Str::limit($item->title, 40) }}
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
                        <th>Description</th>
                        <th>Budget Item</th>
                        <th>Agency</th>
                        <th>Amount</th>
                        <th>Obligated By</th>
                        <th>Date Obligated</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($obligations as $obligation)
                        <tr>
                            <td>
                                <a href="{{ route('obligations.show', $obligation) }}">
                                    {{ \Illuminate\Support\Str::limit($obligation->description, 50) ?: 'Obligation #'.$obligation->id }}
                                </a>
                            </td>
                            <td>{{ $obligation->budgetItem->title }}</td>
                            <td>{{ $obligation->budgetItem->agency->code }}</td>
                            <td>{{ $formatMoney($obligation->amount) }}</td>
                            <td>{{ $obligation->obliger->name }}</td>
                            <td>{{ $obligation->date_obligated->format('M d, Y') }}</td>
                            <td class="text-right">
                                <a href="{{ route('obligations.show', $obligation) }}" class="btn btn-info btn-xs" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('obligations.edit', $obligation) }}" class="btn btn-warning btn-xs" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('obligations.destroy', $obligation) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this obligation?');">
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
                            <td colspan="7" class="text-center text-muted py-4">No obligations found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($obligations->hasPages())
            <div class="card-footer clearfix">
                {{ $obligations->links('pagination::bootstrap-4') }}
            </div>
        @endif
    </div>
@endsection
