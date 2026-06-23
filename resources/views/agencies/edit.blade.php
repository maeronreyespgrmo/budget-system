@extends('layouts.adminlte')

@section('title', 'Edit Agency - ' . config('app.name'))
@section('page_title', 'Edit Agency')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('agencies.index') }}">Agencies</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
    <div class="card card-warning">
        <div class="card-header">
            <h3 class="card-title">Edit: {{ $agency->code }}</h3>
        </div>

        <form action="{{ route('agencies.update', $agency) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body">
                @include('agencies._form')
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save mr-1"></i> Update Agency
                </button>
                <a href="{{ route('agencies.index') }}" class="btn btn-default">Cancel</a>
            </div>
        </form>
    </div>
@endsection
