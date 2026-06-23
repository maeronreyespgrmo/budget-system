@extends('layouts.adminlte')

@section('title', 'Edit Budget Item - ' . config('app.name'))
@section('page_title', 'Edit Budget Item')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('budget-items.index') }}">Budget Items</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
    <div class="card card-warning">
        <div class="card-header">
            <h3 class="card-title">Edit: {{ $budgetItem->title }}</h3>
        </div>

        <form action="{{ route('budget-items.update', $budgetItem) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body">
                @include('budget-items._form')
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save mr-1"></i> Update Budget Item
                </button>
                <a href="{{ route('budget-items.index') }}" class="btn btn-default">Cancel</a>
            </div>
        </form>
    </div>
@endsection
