@extends('layouts.adminlte')

@section('title', 'Create Expenditure - ' . config('app.name'))
@section('page_title', 'Create Expenditure')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('expenditures.index') }}">Expenditures</a></li>
    <li class="breadcrumb-item active">Create</li>
@endsection

@section('content')
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">New Expenditure</h3>
        </div>

        <form action="{{ route('expenditures.store') }}" method="POST">
            @csrf
            <div class="card-body">
                @include('expenditures._form')
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i> Save Expenditure
                </button>
                <a href="{{ route('expenditures.index') }}" class="btn btn-default">Cancel</a>
            </div>
        </form>
    </div>
@endsection
