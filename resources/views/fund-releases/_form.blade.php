@php
    $formatMoney = fn ($amount) => '₱' . number_format((float) $amount, 2);
@endphp

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="budget_item_id">Budget Item <span class="text-danger">*</span></label>
            <select name="budget_item_id" id="budget_item_id" class="form-control @error('budget_item_id') is-invalid @enderror" required>
                <option value="">Select budget item</option>
                @foreach ($budgetItems as $item)
                    @php
                        $remaining = (float) $item->approved_amount - (float) $item->released_amount;
                        if (isset($fundRelease) && $fundRelease->budget_item_id === $item->id) {
                            $remaining += (float) $fundRelease->amount;
                        }
                        $selectedId = old('budget_item_id', $fundRelease?->budget_item_id ?? $selectedBudgetItemId ?? '');
                    @endphp
                    <option
                        value="{{ $item->id }}"
                        data-remaining="{{ $remaining }}"
                        @selected($selectedId == $item->id)
                    >
                        {{ $item->agency->code }} - {{ $item->title }}
                        (Remaining: {{ $formatMoney($remaining) }})
                    </option>
                @endforeach
            </select>
            @error('budget_item_id')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label for="release_type">Release Type <span class="text-danger">*</span></label>
            <select name="release_type" id="release_type" class="form-control @error('release_type') is-invalid @enderror" required>
                @foreach ($releaseTypes as $type)
                    <option value="{{ $type }}" @selected(old('release_type', $fundRelease?->release_type ?? 'allotment') === $type)>
                        {{ ucfirst($type) }}
                    </option>
                @endforeach
            </select>
            @error('release_type')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label for="amount">Amount <span class="text-danger">*</span></label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">₱</span>
                </div>
                <input
                    type="number"
                    name="amount"
                    id="amount"
                    class="form-control @error('amount') is-invalid @enderror"
                    value="{{ old('amount', $fundRelease?->amount ?? '') }}"
                    min="0.01"
                    step="0.01"
                    required
                >
            </div>
            @error('amount')
                <span class="invalid-feedback d-block">{{ $message }}</span>
            @enderror
            <small id="remaining-hint" class="text-muted"></small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="form-group">
            <label for="reference_no">Reference No.</label>
            <input
                type="text"
                name="reference_no"
                id="reference_no"
                class="form-control @error('reference_no') is-invalid @enderror"
                value="{{ old('reference_no', $fundRelease?->reference_no ?? '') }}"
                placeholder="e.g. SARO-2026-001"
            >
            @error('reference_no')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <div class="col-md-4">
        <div class="form-group">
            <label for="released_at">Released At <span class="text-danger">*</span></label>
            <input
                type="datetime-local"
                name="released_at"
                id="released_at"
                class="form-control @error('released_at') is-invalid @enderror"
                value="{{ old('released_at', isset($fundRelease) ? $fundRelease->released_at->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}"
                required
            >
            @error('released_at')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        const budgetItemSelect = document.getElementById('budget_item_id');
        const remainingHint = document.getElementById('remaining-hint');

        function updateRemainingHint() {
            const selected = budgetItemSelect.options[budgetItemSelect.selectedIndex];
            if (!selected || !selected.dataset.remaining) {
                remainingHint.textContent = '';
                return;
            }

            const remaining = parseFloat(selected.dataset.remaining).toLocaleString('en-PH', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            });

            remainingHint.textContent = 'Available to release: ₱' + remaining;
        }

        budgetItemSelect.addEventListener('change', updateRemainingHint);
        updateRemainingHint();
    })();
</script>
@endpush
