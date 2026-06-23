@extends('layouts.adminlte')

@section('title', 'Create Approval - ' . config('app.name'))
@section('page_title', 'Create Approval')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('approvals.index') }}">Approvals</a></li>
    <li class="breadcrumb-item active">Create</li>
@endsection

@section('content')
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">New Budget Approval</h3>
        </div>

        <form action="{{ route('approvals.store') }}" method="POST">
            @csrf
            <div class="card-body">
                @include('approvals._form')
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i> Save Approval
                </button>
                <a href="{{ route('approvals.index') }}" class="btn btn-default">Cancel</a>
            </div>
        </form>
    </div>
@endsection
