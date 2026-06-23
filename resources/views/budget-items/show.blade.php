@extends('layouts.adminlte')

@section('title', $budgetItem->title . ' - ' . config('app.name'))
@section('page_title', 'Budget Item Details')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('budget-items.index') }}">Budget Items</a></li>
    <li class="breadcrumb-item active">{{ $budgetItem->title }}</li>
@endsection

@section('content')
    @php
        $formatMoney = fn ($amount) => '₱' . number_format((float) $amount, 2);
    @endphp

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ $budgetItem->title }}</h3>
                    <div class="card-tools">
                        <a href="{{ route('budget-items.edit', $budgetItem) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit mr-1"></i> Edit
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-4">Agency</dt>
                        <dd class="col-sm-8">{{ $budgetItem->agency->code }} - {{ $budgetItem->agency->name }}</dd>

                        <dt class="col-sm-4">Fiscal Year</dt>
                        <dd class="col-sm-8">{{ $budgetItem->fiscalYear->year }}</dd>

                        <dt class="col-sm-4">Category</dt>
                        <dd class="col-sm-8">{{ $budgetItem->category->name }}</dd>

                        <dt class="col-sm-4">Status</dt>
                        <dd class="col-sm-8">@include('partials.status-badge', ['status' => $budgetItem->status])</dd>

                        <dt class="col-sm-4">Approved Amount</dt>
                        <dd class="col-sm-8">{{ $formatMoney($budgetItem->approved_amount) }}</dd>

                        <dt class="col-sm-4">Released Amount</dt>
                        <dd class="col-sm-8">{{ $formatMoney($budgetItem->released_amount) }}</dd>

                        <dt class="col-sm-4">Remaining Amount</dt>
                        <dd class="col-sm-8">{{ $formatMoney($budgetItem->remaining_amount) }}</dd>

                        <dt class="col-sm-4">Created By</dt>
                        <dd class="col-sm-8">{{ $budgetItem->creator->name }}</dd>

                        <dt class="col-sm-4">Approved By</dt>
                        <dd class="col-sm-8">{{ $budgetItem->approver?->name ?? '—' }}</dd>

                        <dt class="col-sm-4">Description</dt>
                        <dd class="col-sm-8">{{ $budgetItem->description ?: '—' }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="info-box bg-info">
                <span class="info-box-icon"><i class="fas fa-wallet"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Approved</span>
                    <span class="info-box-number">{{ $formatMoney($budgetItem->approved_amount) }}</span>
                </div>
            </div>
            <div class="info-box bg-success">
                <span class="info-box-icon"><i class="fas fa-hand-holding-usd"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Released</span>
                    <span class="info-box-number">{{ $formatMoney($budgetItem->released_amount) }}</span>
                </div>
            </div>
            <div class="info-box bg-warning">
                <span class="info-box-icon"><i class="fas fa-piggy-bank"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Remaining</span>
                    <span class="info-box-number">{{ $formatMoney($budgetItem->remaining_amount) }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Fund Releases</h3>
                    <div class="card-tools">
                        <a href="{{ route('fund-releases.create', ['budget_item_id' => $budgetItem->id]) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus mr-1"></i> Add Release
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <tbody>
                            @forelse ($budgetItem->fundReleases as $release)
                                <tr>
                                    <td>
                                        <a href="{{ route('fund-releases.show', $release) }}">
                                            {{ $release->reference_no ?? 'Release #'.$release->id }}
                                        </a>
                                    </td>
                                    <td class="text-right">{{ $formatMoney($release->amount) }}</td>
                                </tr>
                            @empty
                                <tr><td class="text-muted p-3">No releases yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Obligations</h3>
                    <div class="card-tools">
                        <a href="{{ route('obligations.create', ['budget_item_id' => $budgetItem->id]) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus mr-1"></i> Add Obligation
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <tbody>
                            @forelse ($budgetItem->obligations as $obligation)
                                <tr>
                                    <td>
                                        <a href="{{ route('obligations.show', $obligation) }}">
                                            {{ \Illuminate\Support\Str::limit($obligation->description, 30) ?: 'Obligation #'.$obligation->id }}
                                        </a>
                                    </td>
                                    <td class="text-right">{{ $formatMoney($obligation->amount) }}</td>
                                </tr>
                            @empty
                                <tr><td class="text-muted p-3">No obligations yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Expenditures</h3>
                    <div class="card-tools">
                        <a href="{{ route('expenditures.create', ['budget_item_id' => $budgetItem->id]) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus mr-1"></i> Add Expenditure
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <tbody>
                            @forelse ($budgetItem->expenditures as $expenditure)
                                <tr>
                                    <td>
                                        <a href="{{ route('expenditures.show', $expenditure) }}">
                                            {{ $expenditure->payee }}
                                        </a>
                                    </td>
                                    <td class="text-right">{{ $formatMoney($expenditure->amount) }}</td>
                                </tr>
                            @empty
                                <tr><td class="text-muted p-3">No expenditures yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Approval History</h3>
                    <div class="card-tools">
                        <a href="{{ route('approvals.create', ['budget_item_id' => $budgetItem->id]) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus mr-1"></i> New Approval
                        </a>
                    </div>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Decision</th>
                                <th>Approved By</th>
                                <th>Remarks</th>
                                <th>Decision Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($budgetItem->approvals->sortByDesc('approved_at') as $approval)
                                <tr>
                                    <td>
                                        <a href="{{ route('approvals.show', $approval) }}">
                                            @include('partials.approval-status-badge', ['status' => $approval->status])
                                        </a>
                                    </td>
                                    <td>{{ $approval->approver->name }}</td>
                                    <td>{{ \Illuminate\Support\Str::limit($approval->remarks, 60) ?: '—' }}</td>
                                    <td>{{ $approval->approved_at->format('M d, Y h:i A') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">No approval records yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
