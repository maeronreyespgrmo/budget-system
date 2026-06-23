@php
    $formatMoney = fn ($amount) => '₱' . number_format((float) $amount, 2);
@endphp

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="title">Title <span class="text-danger">*</span></label>
            <input
                type="text"
                name="title"
                id="title"
                class="form-control @error('title') is-invalid @enderror"
                value="{{ old('title', $budgetItem?->title ?? '') }}"
                required
            >
            @error('title')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label for="status">Status <span class="text-danger">*</span></label>
            <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected(old('status', $budgetItem?->status ?? 'draft') === $status)>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>
            @error('status')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label for="agency_id">Agency <span class="text-danger">*</span></label>
            <select name="agency_id" id="agency_id" class="form-control @error('agency_id') is-invalid @enderror" required>
                <option value="">Select agency</option>
                @foreach ($agencies as $agency)
                    <option value="{{ $agency->id }}" @selected(old('agency_id', $budgetItem?->agency_id ?? auth()->user()->agency_id) == $agency->id)>
                        {{ $agency->code }} - {{ $agency->name }}
                    </option>
                @endforeach
            </select>
            @error('agency_id')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <div class="col-md-4">
        <div class="form-group">
            <label for="fiscal_year_id">Fiscal Year <span class="text-danger">*</span></label>
            <select name="fiscal_year_id" id="fiscal_year_id" class="form-control @error('fiscal_year_id') is-invalid @enderror" required>
                <option value="">Select fiscal year</option>
                @foreach ($fiscalYears as $fiscalYear)
                    <option value="{{ $fiscalYear->id }}" @selected(old('fiscal_year_id', $budgetItem?->fiscal_year_id ?? $fiscalYears->firstWhere('status', 'open')?->id) == $fiscalYear->id)>
                        {{ $fiscalYear->year }} ({{ ucfirst($fiscalYear->status) }})
                    </option>
                @endforeach
            </select>
            @error('fiscal_year_id')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <div class="col-md-4">
        <div class="form-group">
            <label for="category_id">Category <span class="text-danger">*</span></label>
            <select name="category_id" id="category_id" class="form-control @error('category_id') is-invalid @enderror" required>
                <option value="">Select category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $budgetItem?->category_id ?? '') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="approved_amount">Approved Amount <span class="text-danger">*</span></label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">₱</span>
                </div>
                <input
                    type="number"
                    name="approved_amount"
                    id="approved_amount"
                    class="form-control @error('approved_amount') is-invalid @enderror"
                    value="{{ old('approved_amount', $budgetItem?->approved_amount ?? '') }}"
                    min="0"
                    step="0.01"
                    required
                >
            </div>
            @error('approved_amount')
                <span class="invalid-feedback d-block">{{ $message }}</span>
            @enderror
        </div>
    </div>

    @isset($budgetItem)
        <div class="col-md-6">
            <div class="form-group">
                <label>Released Amount</label>
                <input type="text" class="form-control" value="{{ $formatMoney($budgetItem->released_amount) }}" readonly>
                <small class="text-muted">Updated through fund releases.</small>
            </div>
        </div>
    @endisset
</div>

<div class="form-group">
    <label for="description">Description</label>
    <textarea
        name="description"
        id="description"
        rows="4"
        class="form-control @error('description') is-invalid @enderror"
    >{{ old('description', $budgetItem?->description ?? '') }}</textarea>
    @error('description')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>
