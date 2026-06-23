@extends('layouts.adminlte')

@section('title', 'Expenditures - ' . config('app.name'))
@section('page_title', 'Expenditures')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Expenditures</li>
@endsection

@section('content')
    @php
        $formatMoney = fn ($amount) => '₱' . number_format((float) $amount, 2);
    @endphp

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">All Expenditures</h3>
            <div class="card-tools">
                <a href="{{ route('expenditures.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus mr-1"></i> Add Expenditure
                </a>
            </div>
        </div>

        <div class="card-body border-bottom">
            <form method="GET" action="{{ route('expenditures.index') }}" class="form-row">
                <div class="form-group col-md-3">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search payee, voucher, or budget item..."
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
                    <select name="obligation_id" class="form-control">
                        <option value="">All Obligations</option>
                        @foreach ($obligations as $obligation)
                            <option value="{{ $obligation->id }}" @selected(request('obligation_id') == $obligation->id)>
                                #{{ $obligation->id }}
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
                        <th>Payee</th>
                        <th>Budget Item</th>
                        <th>Agency</th>
                        <th>Obligation</th>
                        <th>Voucher No.</th>
                        <th>Amount</th>
                        <th>Date Paid</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($expenditures as $expenditure)
                        <tr>
                            <td>
                                <a href="{{ route('expenditures.show', $expenditure) }}">{{ $expenditure->payee }}</a>
                            </td>
                            <td>{{ $expenditure->budgetItem->title }}</td>
                            <td>{{ $expenditure->budgetItem->agency->code }}</td>
                            <td>
                                @if ($expenditure->obligation)
                                    <a href="{{ route('obligations.show', $expenditure->obligation) }}">
                                        #{{ $expenditure->obligation->id }}
                                    </a>
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ $expenditure->voucher_no ?? '—' }}</td>
                            <td>{{ $formatMoney($expenditure->amount) }}</td>
                            <td>{{ $expenditure->date_paid->format('M d, Y') }}</td>
                            <td class="text-right">
                                <a href="{{ route('expenditures.show', $expenditure) }}" class="btn btn-info btn-xs" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('expenditures.edit', $expenditure) }}" class="btn btn-warning btn-xs" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('expenditures.destroy', $expenditure) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this expenditure?');">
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
                            <td colspan="8" class="text-center text-muted py-4">No expenditures found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($expenditures->hasPages())
            <div class="card-footer clearfix">
                {{ $expenditures->links('pagination::bootstrap-4') }}
            </div>
        @endif
    </div>
@endsection
