@extends('layouts.adminlte')

@section('title', 'Fund Releases - ' . config('app.name'))
@section('page_title', 'Fund Releases')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Fund Releases</li>
@endsection

@section('content')
    @php
        $formatMoney = fn ($amount) => '₱' . number_format((float) $amount, 2);
    @endphp

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">All Fund Releases</h3>
            <div class="card-tools">
                <a href="{{ route('fund-releases.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus mr-1"></i> Add Fund Release
                </a>
            </div>
        </div>

        <div class="card-body border-bottom">
            <form method="GET" action="{{ route('fund-releases.index') }}" class="form-row">
                <div class="form-group col-md-3">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search reference or budget item..."
                        value="{{ request('search') }}"
                    >
                </div>
                <div class="form-group col-md-2">
                    <select name="agency_id" class="form-control">
                        <option value="">All Agencies</option>
                        @foreach ($agencies as $agency)
                            <option value="{{ $agency->id }}" @selected(request('agency_id') == $agency->id)>
                                {{ $agency->code }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <select name="budget_item_id" class="form-control">
                        <option value="">All Budget Items</option>
                        @foreach ($budgetItems as $item)
                            <option value="{{ $item->id }}" @selected(request('budget_item_id') == $item->id)>
                                {{ $item->agency->code }} - {{ \Illuminate\Support\Str::limit($item->title, 40) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <select name="release_type" class="form-control">
                        <option value="">All Types</option>
                        @foreach ($releaseTypes as $type)
                            <option value="{{ $type }}" @selected(request('release_type') === $type)>
                                {{ ucfirst($type) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <button type="submit" class="btn btn-secondary btn-block">
                        <i class="fas fa-search mr-1"></i> Filter
                    </button>
                </div>
            </form>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-hover text-nowrap">
                <thead>
                    <tr>
                        <th>Reference No.</th>
                        <th>Budget Item</th>
                        <th>Agency</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Released By</th>
                        <th>Released At</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($fundReleases as $release)
                        <tr>
                            <td>
                                <a href="{{ route('fund-releases.show', $release) }}">
                                    {{ $release->reference_no ?? '—' }}
                                </a>
                            </td>
                            <td>{{ $release->budgetItem->title }}</td>
                            <td>{{ $release->budgetItem->agency->code }}</td>
                            <td>@include('partials.release-type-badge', ['type' => $release->release_type])</td>
                            <td>{{ $formatMoney($release->amount) }}</td>
                            <td>{{ $release->releaser->name }}</td>
                            <td>{{ $release->released_at->format('M d, Y h:i A') }}</td>
                            <td class="text-right">
                                <a href="{{ route('fund-releases.show', $release) }}" class="btn btn-info btn-xs" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('fund-releases.edit', $release) }}" class="btn btn-warning btn-xs" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('fund-releases.destroy', $release) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this fund release?');">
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
                            <td colspan="8" class="text-center text-muted py-4">No fund releases found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($fundReleases->hasPages())
            <div class="card-footer clearfix">
                {{ $fundReleases->links('pagination::bootstrap-4') }}
            </div>
        @endif
    </div>
@endsection
