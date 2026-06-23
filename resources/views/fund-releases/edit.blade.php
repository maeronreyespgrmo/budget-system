@extends('layouts.adminlte')

@section('title', 'Edit Fund Release - ' . config('app.name'))
@section('page_title', 'Edit Fund Release')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('fund-releases.index') }}">Fund Releases</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
    <div class="card card-warning">
        <div class="card-header">
            <h3 class="card-title">Edit Fund Release</h3>
        </div>

        <form action="{{ route('fund-releases.update', $fundRelease) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body">
                @include('fund-releases._form')
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save mr-1"></i> Update Fund Release
                </button>
                <a href="{{ route('fund-releases.index') }}" class="btn btn-default">Cancel</a>
            </div>
        </form>
    </div>
@endsection
