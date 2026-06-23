@extends('layouts.adminlte')

@section('title', 'Expenditure Details - ' . config('app.name'))
@section('page_title', 'Expenditure Details')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('expenditures.index') }}">Expenditures</a></li>
    <li class="breadcrumb-item active">{{ $expenditure->voucher_no ?? $expenditure->payee }}</li>
@endsection

@section('content')
    @php
        $formatMoney = fn ($amount) => '₱' . number_format((float) $amount, 2);
    @endphp

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Payment Information</h3>
                    <div class="card-tools">
                        <a href="{{ route('expenditures.edit', $expenditure) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit mr-1"></i> Edit
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-4">Payee</dt>
                        <dd class="col-sm-8">{{ $expenditure->payee }}</dd>

                        <dt class="col-sm-4">Amount</dt>
                        <dd class="col-sm-8">{{ $formatMoney($expenditure->amount) }}</dd>

                        <dt class="col-sm-4">Voucher No.</dt>
                        <dd class="col-sm-8">{{ $expenditure->voucher_no ?? '—' }}</dd>

                        <dt class="col-sm-4">Date Paid</dt>
                        <dd class="col-sm-8">{{ $expenditure->date_paid->format('F d, Y') }}</dd>

                        <dt class="col-sm-4">Recorded By</dt>
                        <dd class="col-sm-8">{{ $expenditure->creator->name }}</dd>

                        <dt class="col-sm-4">Recorded On</dt>
                        <dd class="col-sm-8">{{ $expenditure->created_at->format('F d, Y h:i A') }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="info-box bg-danger">
                <span class="info-box-icon"><i class="fas fa-receipt"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Amount Paid</span>
                    <span class="info-box-number">{{ $formatMoney($expenditure->amount) }}</span>
                </div>
            </div>

            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Budget Item</h3>
                </div>
                <div class="card-body">
                    <p class="mb-1 font-weight-bold">{{ $expenditure->budgetItem->title }}</p>
                    <p class="text-muted mb-2">{{ $expenditure->budgetItem->agency->code }} · FY {{ $expenditure->budgetItem->fiscalYear->year }}</p>
                    <p class="mb-1"><small>Released:</small> {{ $formatMoney($expenditure->budgetItem->released_amount) }}</p>
                    <p class="mb-3"><small>Remaining:</small> {{ $formatMoney($expenditure->budgetItem->remaining_amount) }}</p>
                    <a href="{{ route('budget-items.show', $expenditure->budgetItem) }}" class="btn btn-outline-primary btn-sm btn-block">
                        View Budget Item
                    </a>
                </div>
            </div>

            @if ($expenditure->obligation)
                <div class="card card-outline card-warning">
                    <div class="card-header">
                        <h3 class="card-title">Linked Obligation</h3>
                    </div>
                    <div class="card-body">
                        <p class="mb-1 font-weight-bold">Obligation #{{ $expenditure->obligation->id }}</p>
                        <p class="text-muted mb-2">{{ $expenditure->obligation->description ?: 'No description' }}</p>
                        <p class="mb-3"><small>Obligated:</small> {{ $formatMoney($expenditure->obligation->amount) }}</p>
                        <a href="{{ route('obligations.show', $expenditure->obligation) }}" class="btn btn-outline-warning btn-sm btn-block">
                            View Obligation
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
