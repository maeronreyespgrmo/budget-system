@extends('layouts.adminlte')

@section('title', 'Approval Details - ' . config('app.name'))
@section('page_title', 'Approval Details')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('approvals.index') }}">Approvals</a></li>
    <li class="breadcrumb-item active">Approval #{{ $budgetApproval->id }}</li>
@endsection

@section('content')
    @php
        $formatMoney = fn ($amount) => '₱' . number_format((float) $amount, 2);
    @endphp

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Approval Decision</h3>
                    <div class="card-tools">
                        <a href="{{ route('approvals.edit', $budgetApproval) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit mr-1"></i> Edit
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-4">Decision</dt>
                        <dd class="col-sm-8">@include('partials.approval-status-badge', ['status' => $budgetApproval->status])</dd>

                        <dt class="col-sm-4">Approved By</dt>
                        <dd class="col-sm-8">
                            <a href="{{ route('users.show', $budgetApproval->approver) }}">{{ $budgetApproval->approver->name }}</a>
                        </dd>

                        <dt class="col-sm-4">Decision Date</dt>
                        <dd class="col-sm-8">{{ $budgetApproval->approved_at->format('F d, Y h:i A') }}</dd>

                        <dt class="col-sm-4">Remarks</dt>
                        <dd class="col-sm-8">{{ $budgetApproval->remarks ?: '—' }}</dd>

                        <dt class="col-sm-4">Recorded On</dt>
                        <dd class="col-sm-8">{{ $budgetApproval->created_at->format('F d, Y h:i A') }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Budget Item</h3>
                </div>
                <div class="card-body">
                    <p class="mb-1 font-weight-bold">{{ $budgetApproval->budgetItem->title }}</p>
                    <p class="text-muted mb-2">{{ $budgetApproval->budgetItem->agency->code }} · FY {{ $budgetApproval->budgetItem->fiscalYear->year }}</p>
                    <p class="mb-1"><small>Category:</small> {{ $budgetApproval->budgetItem->category->name }}</p>
                    <p class="mb-1"><small>Current Status:</small> @include('partials.status-badge', ['status' => $budgetApproval->budgetItem->status])</p>
                    <p class="mb-3"><small>Approved Amount:</small> {{ $formatMoney($budgetApproval->budgetItem->approved_amount) }}</p>
                    <a href="{{ route('budget-items.show', $budgetApproval->budgetItem) }}" class="btn btn-outline-primary btn-sm btn-block">
                        View Budget Item
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
