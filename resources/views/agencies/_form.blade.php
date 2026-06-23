<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label for="code">Agency Code <span class="text-danger">*</span></label>
            <input
                type="text"
                name="code"
                id="code"
                class="form-control @error('code') is-invalid @enderror"
                value="{{ old('code', $agency?->code ?? '') }}"
                placeholder="e.g. DPWH"
                required
            >
            @error('code')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <div class="col-md-8">
        <div class="form-group">
            <label for="name">Agency Name <span class="text-danger">*</span></label>
            <input
                type="text"
                name="name"
                id="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $agency?->name ?? '') }}"
                placeholder="e.g. Department of Public Works and Highways"
                required
            >
            @error('name')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>

<div class="form-group">
    <label for="parent_id">Parent Agency</label>
    <select name="parent_id" id="parent_id" class="form-control @error('parent_id') is-invalid @enderror">
        <option value="">No parent (top-level agency)</option>
        @foreach ($parentAgencies as $parentAgency)
            <option value="{{ $parentAgency->id }}" @selected(old('parent_id', $agency?->parent_id ?? '') == $parentAgency->id)>
                {{ $parentAgency->code }} - {{ $parentAgency->name }}
            </option>
        @endforeach
    </select>
    @error('parent_id')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
    <small class="text-muted">Optional. Use this to build agency hierarchy.</small>
</div>
