@extends('layouts.adminlte')

@section('title', 'Create Fund Release - ' . config('app.name'))
@section('page_title', 'Create Fund Release')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('fund-releases.index') }}">Fund Releases</a></li>
    <li class="breadcrumb-item active">Create</li>
@endsection

@section('content')
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">New Fund Release</h3>
        </div>

        <form action="{{ route('fund-releases.store') }}" method="POST">
            @csrf
            <div class="card-body">
                @include('fund-releases._form')
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i> Save Fund Release
                </button>
                <a href="{{ route('fund-releases.index') }}" class="btn btn-default">Cancel</a>
            </div>
        </form>
    </div>
@endsection
