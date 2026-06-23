@extends('layouts.adminlte')

@section('title', 'Create Agency - ' . config('app.name'))
@section('page_title', 'Create Agency')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('agencies.index') }}">Agencies</a></li>
    <li class="breadcrumb-item active">Create</li>
@endsection

@section('content')
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">New Agency</h3>
        </div>

        <form action="{{ route('agencies.store') }}" method="POST">
            @csrf
            <div class="card-body">
                @include('agencies._form')
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i> Save Agency
                </button>
                <a href="{{ route('agencies.index') }}" class="btn btn-default">Cancel</a>
            </div>
        </form>
    </div>
@endsection
