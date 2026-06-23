@extends('layouts.adminlte')

@section('title', 'Dashboard - ' . config('app.name'))
@section('page_title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
    @php
        $formatMoney = fn ($amount) => '₱' . number_format((float) $amount, 2);
        $statusColors = [
            'draft' => 'secondary',
            'submitted' => 'info',
            'approved' => 'success',
            'rejected' => 'danger',
        ];
    @endphp

    @if ($currentFiscalYear)
        <div class="alert alert-info">
            <i class="fas fa-calendar-alt mr-2"></i>
            Active Fiscal Year: <strong>{{ $currentFiscalYear->year }}</strong>
            ({{ $currentFiscalYear->start_date->format('M d, Y') }} - {{ $currentFiscalYear->end_date->format('M d, Y') }})
        </div>
    @endif

    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $formatMoney($stats['approved_budget']) }}</h3>
                    <p>Approved Budget</p>
                </div>
                <div class="icon"><i class="fas fa-wallet"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $formatMoney($stats['released_funds']) }}</h3>
                    <p>Released Funds</p>
                </div>
                <div class="icon"><i class="fas fa-hand-holding-usd"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $formatMoney($stats['remaining_budget']) }}</h3>
                    <p>Remaining Budget</p>
                </div>
                <div class="icon"><i class="fas fa-piggy-bank"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ $formatMoney($stats['total_expenditures']) }}</h3>
                    <p>Total Expenditures</p>
                </div>
                <div class="icon"><i class="fas fa-receipt"></i></div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3 col-sm-6">
            <div class="info-box">
                <span class="info-box-icon bg-primary"><i class="fas fa-building"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Agencies</span>
                    <span class="info-box-number">{{ number_format($stats['agencies']) }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="info-box">
                <span class="info-box-icon bg-secondary"><i class="fas fa-users"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Users</span>
                    <span class="info-box-number">{{ number_format($stats['users']) }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="info-box">
                <span class="info-box-icon bg-info"><i class="fas fa-file-invoice-dollar"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Budget Items</span>
                    <span class="info-box-number">{{ number_format($stats['budget_items']) }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="info-box">
                <span class="info-box-icon bg-success"><i class="fas fa-file-contract"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Obligations</span>
                    <span class="info-box-number">{{ number_format($stats['obligations']) }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Budget Items by Status</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <tbody>
                            @forelse ($budgetByStatus as $status => $total)
                                <tr>
                                    <td>
                                        <span class="badge badge-{{ $statusColors[$status] ?? 'light' }}">
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>
                                    <td class="text-right font-weight-bold">{{ $total }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted py-3">No budget items yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Recent Budget Items</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Agency</th>
                                <th>Category</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentBudgetItems as $item)
                                <tr>
                                    <td>
                                        <a href="{{ route('budget-items.show', $item) }}">{{ $item->title }}</a>
                                    </td>
                                    <td>{{ $item->agency->code }}</td>
                                    <td>{{ $item->category->name }}</td>
                                    <td>{{ $formatMoney($item->approved_amount) }}</td>
                                    <td>
                                        <span class="badge badge-{{ $statusColors[$item->status] ?? 'light' }}">
                                            {{ ucfirst($item->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">No budget items found.</td>
                                </tr>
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
                    <h3 class="card-title">Recent Fund Releases</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Reference No.</th>
                                <th>Budget Item</th>
                                <th>Agency</th>
                                <th>Type</th>
                                <th>Amount</th>
                                <th>Released By</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentReleases as $release)
                                <tr>
                                    <td>
                                        <a href="{{ route('fund-releases.show', $release) }}">
                                            {{ $release->reference_no ?? '—' }}
                                        </a>
                                    </td>
                                    <td>{{ $release->budgetItem->title }}</td>
                                    <td>{{ $release->budgetItem->agency->code }}</td>
                                    <td>{{ ucfirst($release->release_type) }}</td>
                                    <td>{{ $formatMoney($release->amount) }}</td>
                                    <td>{{ $release->releaser->name }}</td>
                                    <td>{{ $release->released_at->format('M d, Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">No fund releases recorded yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
