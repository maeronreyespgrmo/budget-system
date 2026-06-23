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
                        $expended = (float) ($item->expended_total ?? 0);
                        $available = (float) $item->released_amount - $expended;
                        if (isset($expenditure) && $expenditure->budget_item_id === $item->id) {
                            $available += (float) $expenditure->amount;
                        }
                        $selectedBudgetId = old('budget_item_id', $expenditure?->budget_item_id ?? $selectedBudgetItemId ?? '');
                    @endphp
                    <option
                        value="{{ $item->id }}"
                        data-available="{{ max($available, 0) }}"
                        @selected($selectedBudgetId == $item->id)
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
            <label for="obligation_id">Obligation (optional)</label>
            <select name="obligation_id" id="obligation_id" class="form-control @error('obligation_id') is-invalid @enderror">
                <option value="">No linked obligation</option>
                @foreach ($obligations as $obligation)
                    @php
                        $expended = (float) ($obligation->expended_total ?? 0);
                        $available = (float) $obligation->amount - $expended;
                        if (isset($expenditure) && $expenditure->obligation_id === $obligation->id) {
                            $available += (float) $expenditure->amount;
                        }
                        $selectedObligationId = old('obligation_id', $expenditure?->obligation_id ?? $selectedObligationId ?? '');
                    @endphp
                    <option
                        value="{{ $obligation->id }}"
                        data-budget-item-id="{{ $obligation->budget_item_id }}"
                        data-available="{{ max($available, 0) }}"
                        @selected($selectedObligationId == $obligation->id)
                    >
                        #{{ $obligation->id }} -
                        {{ \Illuminate\Support\Str::limit($obligation->description, 40) ?: 'Obligation' }}
                        (Available: {{ $formatMoney(max($available, 0)) }})
                    </option>
                @endforeach
            </select>
            @error('obligation_id')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
            <small id="obligation-hint" class="text-muted"></small>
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
                    value="{{ old('amount', $expenditure?->amount ?? '') }}"
                    min="0.01"
                    step="0.01"
                    required
                >
            </div>
            @error('amount')
                <span class="invalid-feedback d-block">{{ $message }}</span>
            @enderror
            <small id="budget-hint" class="text-muted"></small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="form-group">
            <label for="payee">Payee <span class="text-danger">*</span></label>
            <input
                type="text"
                name="payee"
                id="payee"
                class="form-control @error('payee') is-invalid @enderror"
                value="{{ old('payee', $expenditure?->payee ?? '') }}"
                placeholder="Vendor or recipient name"
                required
            >
            @error('payee')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <div class="col-md-4">
        <div class="form-group">
            <label for="voucher_no">Voucher No.</label>
            <input
                type="text"
                name="voucher_no"
                id="voucher_no"
                class="form-control @error('voucher_no') is-invalid @enderror"
                value="{{ old('voucher_no', $expenditure?->voucher_no ?? '') }}"
                placeholder="e.g. DV-2026-00045"
            >
            @error('voucher_no')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label for="date_paid">Date Paid <span class="text-danger">*</span></label>
            <input
                type="date"
                name="date_paid"
                id="date_paid"
                class="form-control @error('date_paid') is-invalid @enderror"
                value="{{ old('date_paid', isset($expenditure) ? $expenditure->date_paid->format('Y-m-d') : now()->format('Y-m-d')) }}"
                required
            >
            @error('date_paid')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        const budgetItemSelect = document.getElementById('budget_item_id');
        const obligationSelect = document.getElementById('obligation_id');
        const budgetHint = document.getElementById('budget-hint');
        const obligationHint = document.getElementById('obligation-hint');
        const obligationOptions = Array.from(obligationSelect.options).slice(1);

        function formatAmount(value) {
            return parseFloat(value).toLocaleString('en-PH', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            });
        }

        function updateBudgetHint() {
            const selected = budgetItemSelect.options[budgetItemSelect.selectedIndex];
            budgetHint.textContent = selected && selected.dataset.available
                ? 'Available from released funds: ₱' + formatAmount(selected.dataset.available)
                : '';
        }

        function filterObligations() {
            const budgetItemId = budgetItemSelect.value;
            let hasVisible = false;

            obligationOptions.forEach(function (option) {
                const matches = !budgetItemId || option.dataset.budgetItemId === budgetItemId;
                option.hidden = !matches;
                if (matches) {
                    hasVisible = true;
                }
            });

            const selected = obligationSelect.options[obligationSelect.selectedIndex];
            if (selected && selected.hidden) {
                obligationSelect.value = '';
            }

            if (!budgetItemId) {
                obligationHint.textContent = '';
                return;
            }

            if (!hasVisible) {
                obligationHint.textContent = 'No obligations available for this budget item.';
            } else if (obligationSelect.value) {
                updateObligationHint();
            } else {
                obligationHint.textContent = '';
            }
        }

        function updateObligationHint() {
            const selected = obligationSelect.options[obligationSelect.selectedIndex];
            obligationHint.textContent = selected && selected.value && selected.dataset.available
                ? 'Obligation unexpended balance: ₱' + formatAmount(selected.dataset.available)
                : '';
        }

        budgetItemSelect.addEventListener('change', function () {
            updateBudgetHint();
            filterObligations();
        });

        obligationSelect.addEventListener('change', updateObligationHint);

        updateBudgetHint();
        filterObligations();
        updateObligationHint();
    })();
</script>
@endpush
