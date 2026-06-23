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
                        $obligated = (float) ($item->obligated_total ?? 0);
                        $available = (float) $item->released_amount - $obligated;
                        if (isset($obligation) && $obligation->budget_item_id === $item->id) {
                            $available += (float) $obligation->amount;
                        }
                        $selectedId = old('budget_item_id', $obligation?->budget_item_id ?? $selectedBudgetItemId ?? '');
                    @endphp
                    <option
                        value="{{ $item->id }}"
                        data-available="{{ max($available, 0) }}"
                        @selected($selectedId == $item->id)
                    >
                        {{ $item->agency->code }} - {{ $item->title }}
                        (Available: {{ $formatMoney(max($available, 0)) }})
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
            <label for="date_obligated">Date Obligated <span class="text-danger">*</span></label>
            <input
                type="date"
                name="date_obligated"
                id="date_obligated"
                class="form-control @error('date_obligated') is-invalid @enderror"
                value="{{ old('date_obligated', isset($obligation) ? $obligation->date_obligated->format('Y-m-d') : now()->format('Y-m-d')) }}"
                required
            >
            @error('date_obligated')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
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
                    value="{{ old('amount', $obligation?->amount ?? '') }}"
                    min="0.01"
                    step="0.01"
                    required
                >
            </div>
            @error('amount')
                <span class="invalid-feedback d-block">{{ $message }}</span>
            @enderror
            <small id="available-hint" class="text-muted"></small>
        </div>
    </div>
</div>

<div class="form-group">
    <label for="description">Description</label>
    <textarea
        name="description"
        id="description"
        rows="4"
        class="form-control @error('description') is-invalid @enderror"
        placeholder="Describe the commitment or contract..."
    >{{ old('description', $obligation?->description ?? '') }}</textarea>
    @error('description')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

@push('scripts')
<script>
    (function () {
        const budgetItemSelect = document.getElementById('budget_item_id');
        const availableHint = document.getElementById('available-hint');

        function updateAvailableHint() {
            const selected = budgetItemSelect.options[budgetItemSelect.selectedIndex];
            if (!selected || !selected.dataset.available) {
                availableHint.textContent = '';
                return;
            }

            const available = parseFloat(selected.dataset.available).toLocaleString('en-PH', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            });

            availableHint.textContent = 'Available to obligate from released funds: ₱' + available;
        }

        budgetItemSelect.addEventListener('change', updateAvailableHint);
        updateAvailableHint();
    })();
</script>
@endpush
