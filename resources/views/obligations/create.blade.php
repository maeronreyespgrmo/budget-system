@extends('layouts.adminlte')

@section('title', 'Create Obligation - ' . config('app.name'))
@section('page_title', 'Create Obligation')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('obligations.index') }}">Obligations</a></li>
    <li class="breadcrumb-item active">Create</li>
@endsection

@section('content')
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">New Obligation</h3>
        </div>

        <form action="{{ route('obligations.store') }}" method="POST">
            @csrf
            <div class="card-body">
                @include('obligations._form')
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i> Save Obligation
                </button>
                <a href="{{ route('obligations.index') }}" class="btn btn-default">Cancel</a>
            </div>
        </form>
    </div>
@endsection
