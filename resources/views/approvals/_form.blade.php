<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="budget_item_id">Budget Item <span class="text-danger">*</span></label>
            <select name="budget_item_id" id="budget_item_id" class="form-control @error('budget_item_id') is-invalid @enderror" required>
                <option value="">Select budget item</option>
                @foreach ($budgetItems as $item)
                    <option
                        value="{{ $item->id }}"
                        @selected(old('budget_item_id', $budgetApproval?->budget_item_id ?? $selectedBudgetItemId ?? '') == $item->id)
                    >
                        {{ $item->agency->code }} - {{ $item->title }}
                        ({{ ucfirst($item->status) }} · FY {{ $item->fiscalYear->year }})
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
            <label for="status">Decision <span class="text-danger">*</span></label>
            <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected(old('status', $budgetApproval?->status ?? '') === $status)>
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
    <div class="col-md-6">
        <div class="form-group">
            <label for="approved_at">Decision Date <span class="text-danger">*</span></label>
            <input
                type="datetime-local"
                name="approved_at"
                id="approved_at"
                class="form-control @error('approved_at') is-invalid @enderror"
                value="{{ old('approved_at', isset($budgetApproval) ? $budgetApproval->approved_at->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}"
                required
            >
            @error('approved_at')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>

<div class="form-group">
    <label for="remarks">Remarks</label>
    <textarea
        name="remarks"
        id="remarks"
        rows="4"
        class="form-control @error('remarks') is-invalid @enderror"
        placeholder="Approval notes, rejection reason, or return instructions..."
    >{{ old('remarks', $budgetApproval?->remarks ?? '') }}</textarea>
    @error('remarks')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>
