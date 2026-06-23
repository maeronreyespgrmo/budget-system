@extends('layouts.adminlte')

@section('title', $agency->code . ' - ' . config('app.name'))
@section('page_title', 'Agency Details')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('agencies.index') }}">Agencies</a></li>
    <li class="breadcrumb-item active">{{ $agency->code }}</li>
@endsection

@section('content')
    @php
        $formatMoney = fn ($amount) => '₱' . number_format((float) $amount, 2);
    @endphp

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ $agency->code }} — {{ $agency->name }}</h3>
                    <div class="card-tools">
                        <a href="{{ route('agencies.edit', $agency) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit mr-1"></i> Edit
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-4">Agency Code</dt>
                        <dd class="col-sm-8">{{ $agency->code }}</dd>

                        <dt class="col-sm-4">Agency Name</dt>
                        <dd class="col-sm-8">{{ $agency->name }}</dd>

                        <dt class="col-sm-4">Parent Agency</dt>
                        <dd class="col-sm-8">
                            @if ($agency->parent)
                                <a href="{{ route('agencies.show', $agency->parent) }}">
                                    {{ $agency->parent->code }} - {{ $agency->parent->name }}
                                </a>
                            @else
                                Top-level agency
                            @endif
                        </dd>

                        <dt class="col-sm-4">Created</dt>
                        <dd class="col-sm-8">{{ $agency->created_at->format('F d, Y') }}</dd>
                    </dl>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Recent Budget Items</h3>
                    <div class="card-tools">
                        <a href="{{ route('budget-items.index', ['agency_id' => $agency->id]) }}" class="btn btn-outline-primary btn-sm">
                            View All
                        </a>
                    </div>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Fiscal Year</th>
                                <th>Category</th>
                                <th>Approved</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentBudgetItems as $item)
                                <tr>
                                    <td>
                                        <a href="{{ route('budget-items.show', $item) }}">{{ $item->title }}</a>
                                    </td>
                                    <td>{{ $item->fiscalYear->year }}</td>
                                    <td>{{ $item->category->name }}</td>
                                    <td>{{ $formatMoney($item->approved_amount) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">No budget items for this agency yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="info-box bg-primary">
                <span class="info-box-icon"><i class="fas fa-users"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Users</span>
                    <span class="info-box-number">{{ $agency->users_count }}</span>
                </div>
            </div>
            <div class="info-box bg-info">
                <span class="info-box-icon"><i class="fas fa-file-invoice-dollar"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Budget Items</span>
                    <span class="info-box-number">{{ $agency->budget_items_count }}</span>
                </div>
            </div>
            <div class="info-box bg-secondary">
                <span class="info-box-icon"><i class="fas fa-sitemap"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Sub-Agencies</span>
                    <span class="info-box-number">{{ $agency->children_count }}</span>
                </div>
            </div>

            @if ($agency->children->isNotEmpty())
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Sub-Agencies</h3>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            @foreach ($agency->children as $child)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <a href="{{ route('agencies.show', $child) }}">{{ $child->code }}</a>
                                    <small class="text-muted">{{ \Illuminate\Support\Str::limit($child->name, 25) }}</small>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Assigned Users</h3>
                    <div class="card-tools">
                        <a href="{{ route('users.create', ['agency_id' => $agency->id]) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus mr-1"></i> Add User
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if ($agency->users->isNotEmpty())
                        <ul class="list-group list-group-flush">
                            @foreach ($agency->users as $user)
                                <li class="list-group-item">
                                    <a href="{{ route('users.show', $user) }}"><strong>{{ $user->name }}</strong></a><br>
                                    <small class="text-muted">{{ $user->email }} · {{ ucwords(str_replace('_', ' ', $user->role->name)) }}</small>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted p-3 mb-0">No users assigned to this agency yet.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
