@extends('layouts.adminlte')

@section('title', 'Edit Obligation - ' . config('app.name'))
@section('page_title', 'Edit Obligation')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('obligations.index') }}">Obligations</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
    <div class="card card-warning">
        <div class="card-header">
            <h3 class="card-title">Edit Obligation</h3>
        </div>

        <form action="{{ route('obligations.update', $obligation) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body">
                @include('obligations._form')
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save mr-1"></i> Update Obligation
                </button>
                <a href="{{ route('obligations.index') }}" class="btn btn-default">Cancel</a>
            </div>
        </form>
    </div>
@endsection
