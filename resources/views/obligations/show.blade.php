@extends('layouts.adminlte')

@section('title', 'Obligation Details - ' . config('app.name'))
@section('page_title', 'Obligation Details')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('obligations.index') }}">Obligations</a></li>
    <li class="breadcrumb-item active">Obligation #{{ $obligation->id }}</li>
@endsection

@section('content')
    @php
        $formatMoney = fn ($amount) => '₱' . number_format((float) $amount, 2);
        $expendedTotal = $obligation->expenditures->sum('amount');
        $unexpendedBalance = (float) $obligation->amount - (float) $expendedTotal;
    @endphp

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Obligation Information</h3>
                    <div class="card-tools">
                        <a href="{{ route('obligations.edit', $obligation) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit mr-1"></i> Edit
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-4">Amount</dt>
                        <dd class="col-sm-8">{{ $formatMoney($obligation->amount) }}</dd>

                        <dt class="col-sm-4">Date Obligated</dt>
                        <dd class="col-sm-8">{{ $obligation->date_obligated->format('F d, Y') }}</dd>

                        <dt class="col-sm-4">Obligated By</dt>
                        <dd class="col-sm-8">{{ $obligation->obliger->name }}</dd>

                        <dt class="col-sm-4">Description</dt>
                        <dd class="col-sm-8">{{ $obligation->description ?: '—' }}</dd>

                        <dt class="col-sm-4">Recorded On</dt>
                        <dd class="col-sm-8">{{ $obligation->created_at->format('F d, Y h:i A') }}</dd>
                    </dl>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Linked Expenditures</h3>
                    <div class="card-tools">
                        <a href="{{ route('expenditures.create', ['budget_item_id' => $obligation->budget_item_id, 'obligation_id' => $obligation->id]) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus mr-1"></i> Add Expenditure
                        </a>
                    </div>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Payee</th>
                                <th>Voucher No.</th>
                                <th>Amount</th>
                                <th>Date Paid</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($obligation->expenditures as $expenditure)
                                <tr>
                                    <td>
                                        <a href="{{ route('expenditures.show', $expenditure) }}">{{ $expenditure->payee }}</a>
                                    </td>
                                    <td>{{ $expenditure->voucher_no ?? '—' }}</td>
                                    <td>{{ $formatMoney($expenditure->amount) }}</td>
                                    <td>{{ $expenditure->date_paid->format('M d, Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">No expenditures linked to this obligation yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="info-box bg-warning">
                <span class="info-box-icon"><i class="fas fa-file-contract"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Obligated</span>
                    <span class="info-box-number">{{ $formatMoney($obligation->amount) }}</span>
                </div>
            </div>
            <div class="info-box bg-success">
                <span class="info-box-icon"><i class="fas fa-receipt"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Expended</span>
                    <span class="info-box-number">{{ $formatMoney($expendedTotal) }}</span>
                </div>
            </div>
            <div class="info-box bg-info">
                <span class="info-box-icon"><i class="fas fa-balance-scale"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Unexpended Balance</span>
                    <span class="info-box-number">{{ $formatMoney($unexpendedBalance) }}</span>
                </div>
            </div>

            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Linked Budget Item</h3>
                </div>
                <div class="card-body">
                    <p class="mb-1 font-weight-bold">{{ $obligation->budgetItem->title }}</p>
                    <p class="text-muted mb-2">{{ $obligation->budgetItem->agency->code }} · FY {{ $obligation->budgetItem->fiscalYear->year }}</p>
                    <p class="mb-1"><small>Released:</small> {{ $formatMoney($obligation->budgetItem->released_amount) }}</p>
                    <p class="mb-3"><small>Remaining:</small> {{ $formatMoney($obligation->budgetItem->remaining_amount) }}</p>
                    <a href="{{ route('budget-items.show', $obligation->budgetItem) }}" class="btn btn-outline-primary btn-sm btn-block">
                        View Budget Item
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
