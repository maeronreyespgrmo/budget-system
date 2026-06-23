@extends('layouts.adminlte')

@section('title', 'Fund Release Details - ' . config('app.name'))
@section('page_title', 'Fund Release Details')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('fund-releases.index') }}">Fund Releases</a></li>
    <li class="breadcrumb-item active">{{ $fundRelease->reference_no ?? 'Release #'.$fundRelease->id }}</li>
@endsection

@section('content')
    @php
        $formatMoney = fn ($amount) => '₱' . number_format((float) $amount, 2);
    @endphp

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Release Information</h3>
                    <div class="card-tools">
                        <a href="{{ route('fund-releases.edit', $fundRelease) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit mr-1"></i> Edit
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-4">Reference No.</dt>
                        <dd class="col-sm-8">{{ $fundRelease->reference_no ?? '—' }}</dd>

                        <dt class="col-sm-4">Release Type</dt>
                        <dd class="col-sm-8">@include('partials.release-type-badge', ['type' => $fundRelease->release_type])</dd>

                        <dt class="col-sm-4">Amount</dt>
                        <dd class="col-sm-8">{{ $formatMoney($fundRelease->amount) }}</dd>

                        <dt class="col-sm-4">Released By</dt>
                        <dd class="col-sm-8">{{ $fundRelease->releaser->name }}</dd>

                        <dt class="col-sm-4">Released At</dt>
                        <dd class="col-sm-8">{{ $fundRelease->released_at->format('F d, Y h:i A') }}</dd>

                        <dt class="col-sm-4">Recorded On</dt>
                        <dd class="col-sm-8">{{ $fundRelease->created_at->format('F d, Y h:i A') }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Linked Budget Item</h3>
                </div>
                <div class="card-body">
                    <p class="mb-1 font-weight-bold">{{ $fundRelease->budgetItem->title }}</p>
                    <p class="text-muted mb-2">{{ $fundRelease->budgetItem->agency->code }} · FY {{ $fundRelease->budgetItem->fiscalYear->year }}</p>
                    <p class="mb-1"><small>Category:</small> {{ $fundRelease->budgetItem->category->name }}</p>
                    <p class="mb-1"><small>Approved:</small> {{ $formatMoney($fundRelease->budgetItem->approved_amount) }}</p>
                    <p class="mb-1"><small>Released:</small> {{ $formatMoney($fundRelease->budgetItem->released_amount) }}</p>
                    <p class="mb-3"><small>Remaining:</small> {{ $formatMoney($fundRelease->budgetItem->remaining_amount) }}</p>
                    <a href="{{ route('budget-items.show', $fundRelease->budgetItem) }}" class="btn btn-outline-primary btn-sm btn-block">
                        View Budget Item
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
