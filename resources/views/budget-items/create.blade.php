@extends('layouts.adminlte')

@section('title', 'Create Budget Item - ' . config('app.name'))
@section('page_title', 'Create Budget Item')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('budget-items.index') }}">Budget Items</a></li>
    <li class="breadcrumb-item active">Create</li>
@endsection

@section('content')
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">New Budget Item</h3>
        </div>

        <form action="{{ route('budget-items.store') }}" method="POST">
            @csrf
            <div class="card-body">
                @include('budget-items._form')
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i> Save Budget Item
                </button>
                <a href="{{ route('budget-items.index') }}" class="btn btn-default">Cancel</a>
            </div>
        </form>
    </div>
@endsection
