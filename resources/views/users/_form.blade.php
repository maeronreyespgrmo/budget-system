@php
    $formatRole = fn ($role) => ucwords(str_replace('_', ' ', $role));
@endphp

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="name">Full Name <span class="text-danger">*</span></label>
            <input
                type="text"
                name="name"
                id="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $user?->name ?? '') }}"
                required
            >
            @error('name')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label for="email">Email <span class="text-danger">*</span></label>
            <input
                type="email"
                name="email"
                id="email"
                class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email', $user?->email ?? '') }}"
                required
            >
            @error('email')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="role_id">Role <span class="text-danger">*</span></label>
            <select name="role_id" id="role_id" class="form-control @error('role_id') is-invalid @enderror" required>
                <option value="">Select role</option>
                @foreach ($roles as $role)
                    <option value="{{ $role->id }}" @selected(old('role_id', $user?->role_id ?? '') == $role->id)>
                        {{ $formatRole($role->name) }}
                    </option>
                @endforeach
            </select>
            @error('role_id')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label for="agency_id">Agency <span class="text-danger">*</span></label>
            <select name="agency_id" id="agency_id" class="form-control @error('agency_id') is-invalid @enderror" required>
                <option value="">Select agency</option>
                @foreach ($agencies as $agency)
                    <option value="{{ $agency->id }}" @selected(old('agency_id', $user?->agency_id ?? $selectedAgencyId ?? '') == $agency->id)>
                        {{ $agency->code }} - {{ $agency->name }}
                    </option>
                @endforeach
            </select>
            @error('agency_id')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="password">
                Password @unless(isset($user))<span class="text-danger">*</span>@endunless
            </label>
            <input
                type="password"
                name="password"
                id="password"
                class="form-control @error('password') is-invalid @enderror"
                @unless(isset($user)) required @endunless
            >
            @error('password')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
            @isset($user)
                <small class="text-muted">Leave blank to keep the current password.</small>
            @endisset
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label for="password_confirmation">
                Confirm Password @unless(isset($user))<span class="text-danger">*</span>@endunless
            </label>
            <input
                type="password"
                name="password_confirmation"
                id="password_confirmation"
                class="form-control"
                @unless(isset($user)) required @endunless
            >
        </div>
    </div>
</div>
