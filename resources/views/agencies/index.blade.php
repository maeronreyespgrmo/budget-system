@extends('layouts.adminlte')

@section('title', 'Agencies - ' . config('app.name'))
@section('page_title', 'Agencies')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Agencies</li>
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Government Agencies</h3>
            <div class="card-tools">
                <a href="{{ route('agencies.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus mr-1"></i> Add Agency
                </a>
            </div>
        </div>

        <div class="card-body border-bottom">
            <form method="GET" action="{{ route('agencies.index') }}" class="form-row">
                <div class="form-group col-md-4">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search code or name..."
                        value="{{ request('search') }}"
                    >
                </div>
                <div class="form-group col-md-4">
                    <select name="parent_id" class="form-control">
                        <option value="">All Agencies</option>
                        <option value="none" @selected(request('parent_id') === 'none')>Top-level only</option>
                        @foreach ($parentAgencies as $parentAgency)
                            <option value="{{ $parentAgency->id }}" @selected(request('parent_id') == $parentAgency->id)>
                                Under {{ $parentAgency->code }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <button type="submit" class="btn btn-secondary">
                        <i class="fas fa-search mr-1"></i> Filter
                    </button>
                    <a href="{{ route('agencies.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Parent Agency</th>
                        <th>Users</th>
                        <th>Budget Items</th>
                        <th>Sub-Agencies</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($agencies as $agency)
                        <tr>
                            <td>
                                <a href="{{ route('agencies.show', $agency) }}">
                                    <strong>{{ $agency->code }}</strong>
                                </a>
                            </td>
                            <td>{{ $agency->name }}</td>
                            <td>
                                @if ($agency->parent)
                                    <a href="{{ route('agencies.show', $agency->parent) }}">{{ $agency->parent->code }}</a>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>{{ $agency->users_count }}</td>
                            <td>{{ $agency->budget_items_count }}</td>
                            <td>{{ $agency->children_count }}</td>
                            <td class="text-right">
                                <a href="{{ route('agencies.show', $agency) }}" class="btn btn-info btn-xs" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('agencies.edit', $agency) }}" class="btn btn-warning btn-xs" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('agencies.destroy', $agency) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this agency?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-xs" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No agencies found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($agencies->hasPages())
            <div class="card-footer clearfix">
                {{ $agencies->links('pagination::bootstrap-4') }}
            </div>
        @endif
    </div>
@endsection
