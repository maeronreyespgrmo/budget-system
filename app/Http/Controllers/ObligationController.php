<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreObligationRequest;
use App\Http\Requests\UpdateObligationRequest;
use App\Models\Agency;
use App\Models\BudgetItem;
use App\Models\Obligation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ObligationController extends Controller
{
    public function index(Request $request): View
    {
        $obligations = Obligation::query()
            ->with(['budgetItem.agency', 'budgetItem.fiscalYear', 'obliger'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(function ($builder) use ($search) {
                    $builder->where('description', 'like', '%'.$search.'%')
                        ->orWhereHas('budgetItem', fn ($q) => $q->where('title', 'like', '%'.$search.'%'));
                });
            })
            ->when($request->filled('agency_id'), function ($query) use ($request) {
                $query->whereHas('budgetItem', fn ($q) => $q->where('agency_id', $request->integer('agency_id')));
            })
            ->when($request->filled('budget_item_id'), fn ($query) => $query->where('budget_item_id', $request->integer('budget_item_id')))
            ->latest('date_obligated')
            ->paginate(10)
            ->withQueryString();

        return view('obligations.index', [
            'obligations' => $obligations,
            'agencies' => Agency::query()->orderBy('name')->get(),
            'budgetItems' => BudgetItem::query()->with('agency')->orderBy('title')->get(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('obligations.create', $this->formOptions($request->integer('budget_item_id') ?: null));
    }

    public function store(StoreObligationRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $budgetItem = BudgetItem::query()->findOrFail($data['budget_item_id']);

        $this->ensureAmountWithinReleasedFunds($budgetItem, (float) $data['amount']);

        Obligation::query()->create([
            ...$data,
            'obligated_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('obligations.index')
            ->with('success', 'Obligation recorded successfully.');
    }

    public function show(Obligation $obligation): View
    {
        $obligation->load([
            'budgetItem.agency',
            'budgetItem.fiscalYear',
            'budgetItem.category',
            'obliger',
            'expenditures.creator',
        ]);

        return view('obligations.show', compact('obligation'));
    }

    public function edit(Obligation $obligation): View
    {
        return view('obligations.edit', array_merge(
            ['obligation' => $obligation],
            $this->formOptions($obligation->budget_item_id)
        ));
    }

    public function update(UpdateObligationRequest $request, Obligation $obligation): RedirectResponse
    {
        $data = $request->validated();
        $budgetItem = BudgetItem::query()->findOrFail($data['budget_item_id']);

        $this->ensureAmountWithinReleasedFunds($budgetItem, (float) $data['amount'], $obligation);

        $obligation->update($data);

        return redirect()
            ->route('obligations.index')
            ->with('success', 'Obligation updated successfully.');
    }

    public function destroy(Obligation $obligation): RedirectResponse
    {
        if ($obligation->expenditures()->exists()) {
            return redirect()
                ->route('obligations.index')
                ->with('error', 'Cannot delete an obligation with linked expenditures.');
        }

        $obligation->delete();

        return redirect()
            ->route('obligations.index')
            ->with('success', 'Obligation deleted successfully.');
    }

    private function formOptions(?int $selectedBudgetItemId = null): array
    {
        return [
            'budgetItems' => BudgetItem::query()
                ->with(['agency', 'fiscalYear'])
                ->withSum('obligations as obligated_total', 'amount')
                ->orderBy('title')
                ->get(),
            'selectedBudgetItemId' => $selectedBudgetItemId,
        ];
    }

    private function ensureAmountWithinReleasedFunds(BudgetItem $budgetItem, float $amount, ?Obligation $except = null): void
    {
        $existingObligated = $budgetItem->obligations()
            ->when($except, fn ($query) => $query->whereKeyNot($except->id))
            ->sum('amount');

        if ($existingObligated + $amount > $budgetItem->released_amount) {
            throw ValidationException::withMessages([
                'amount' => 'Obligation amount exceeds the released funds available for this budget item.',
            ]);
        }
    }
}
