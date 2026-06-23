@extends('layouts.adminlte')

@section('title', 'Edit Expenditure - ' . config('app.name'))
@section('page_title', 'Edit Expenditure')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('expenditures.index') }}">Expenditures</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
    <div class="card card-warning">
        <div class="card-header">
            <h3 class="card-title">Edit Expenditure</h3>
        </div>

        <form action="{{ route('expenditures.update', $expenditure) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body">
                @include('expenditures._form')
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save mr-1"></i> Update Expenditure
                </button>
                <a href="{{ route('expenditures.index') }}" class="btn btn-default">Cancel</a>
            </div>
        </form>
    </div>
@endsection
