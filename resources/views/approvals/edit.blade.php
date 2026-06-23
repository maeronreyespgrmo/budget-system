@extends('layouts.adminlte')

@section('title', 'Edit Approval - ' . config('app.name'))
@section('page_title', 'Edit Approval')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('approvals.index') }}">Approvals</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
    <div class="card card-warning">
        <div class="card-header">
            <h3 class="card-title">Edit Approval Record</h3>
        </div>

        <form action="{{ route('approvals.update', $budgetApproval) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body">
                @include('approvals._form')
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save mr-1"></i> Update Approval
                </button>
                <a href="{{ route('approvals.index') }}" class="btn btn-default">Cancel</a>
            </div>
        </form>
    </div>
@endsection
