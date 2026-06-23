@extends('layouts.adminlte')

@section('title', $user->name . ' - ' . config('app.name'))
@section('page_title', 'User Details')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('users.index') }}">Users</a></li>
    <li class="breadcrumb-item active">{{ $user->name }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ $user->name }}</h3>
                    <div class="card-tools">
                        <a href="{{ route('users.edit', $user) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit mr-1"></i> Edit
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-4">Full Name</dt>
                        <dd class="col-sm-8">{{ $user->name }}</dd>

                        <dt class="col-sm-4">Email</dt>
                        <dd class="col-sm-8">{{ $user->email }}</dd>

                        <dt class="col-sm-4">Role</dt>
                        <dd class="col-sm-8">
                            <span class="badge badge-primary">
                                {{ ucwords(str_replace('_', ' ', $user->role->name)) }}
                            </span>
                        </dd>

                        <dt class="col-sm-4">Agency</dt>
                        <dd class="col-sm-8">
                            <a href="{{ route('agencies.show', $user->agency) }}">
                                {{ $user->agency->code }} - {{ $user->agency->name }}
                            </a>
                        </dd>

                        <dt class="col-sm-4">Member Since</dt>
                        <dd class="col-sm-8">{{ $user->created_at->format('F d, Y') }}</dd>

                        <dt class="col-sm-4">Last Updated</dt>
                        <dd class="col-sm-8">{{ $user->updated_at->format('F d, Y h:i A') }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="info-box bg-primary">
                <span class="info-box-icon"><i class="fas fa-file-invoice-dollar"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Budget Items Created</span>
                    <span class="info-box-number">{{ $activityCounts['budget_items'] }}</span>
                </div>
            </div>
            <div class="info-box bg-success">
                <span class="info-box-icon"><i class="fas fa-check-circle"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Approvals</span>
                    <span class="info-box-number">{{ $activityCounts['approvals'] }}</span>
                </div>
            </div>
            <div class="info-box bg-info">
                <span class="info-box-icon"><i class="fas fa-hand-holding-usd"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Fund Releases</span>
                    <span class="info-box-number">{{ $activityCounts['fund_releases'] }}</span>
                </div>
            </div>
            <div class="info-box bg-warning">
                <span class="info-box-icon"><i class="fas fa-file-contract"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Obligations</span>
                    <span class="info-box-number">{{ $activityCounts['obligations'] }}</span>
                </div>
            </div>
            <div class="info-box bg-danger">
                <span class="info-box-icon"><i class="fas fa-receipt"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Expenditures</span>
                    <span class="info-box-number">{{ $activityCounts['expenditures'] }}</span>
                </div>
            </div>
        </div>
    </div>
@endsection
