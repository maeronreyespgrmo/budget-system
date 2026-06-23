<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExpenditureRequest;
use App\Http\Requests\UpdateExpenditureRequest;
use App\Models\Agency;
use App\Models\BudgetItem;
use App\Models\Expenditure;
use App\Models\Obligation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ExpenditureController extends Controller
{
    public function index(Request $request): View
    {
        $expenditures = Expenditure::query()
            ->with(['budgetItem.agency', 'obligation', 'creator'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(function ($builder) use ($search) {
                    $builder->where('payee', 'like', '%'.$search.'%')
                        ->orWhere('voucher_no', 'like', '%'.$search.'%')
                        ->orWhereHas('budgetItem', fn ($q) => $q->where('title', 'like', '%'.$search.'%'));
                });
            })
            ->when($request->filled('agency_id'), function ($query) use ($request) {
                $query->whereHas('budgetItem', fn ($q) => $q->where('agency_id', $request->integer('agency_id')));
            })
            ->when($request->filled('budget_item_id'), fn ($query) => $query->where('budget_item_id', $request->integer('budget_item_id')))
            ->when($request->filled('obligation_id'), fn ($query) => $query->where('obligation_id', $request->integer('obligation_id')))
            ->latest('date_paid')
            ->paginate(10)
            ->withQueryString();

        return view('expenditures.index', [
            'expenditures' => $expenditures,
            'agencies' => Agency::query()->orderBy('name')->get(),
            'budgetItems' => BudgetItem::query()->with('agency')->orderBy('title')->get(),
            'obligations' => Obligation::query()->orderByDesc('date_obligated')->get(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('expenditures.create', $this->formOptions(
            $request->integer('budget_item_id') ?: null,
            $request->integer('obligation_id') ?: null,
        ));
    }

    public function store(StoreExpenditureRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $budgetItem = BudgetItem::query()->findOrFail($data['budget_item_id']);

        $this->validateExpenditure($budgetItem, $data);

        Expenditure::query()->create([
            ...$data,
            'created_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('expenditures.index')
            ->with('success', 'Expenditure recorded successfully.');
    }

    public function show(Expenditure $expenditure): View
    {
        $expenditure->load([
            'budgetItem.agency',
            'budgetItem.fiscalYear',
            'budgetItem.category',
            'obligation.obliger',
            'creator',
        ]);

        return view('expenditures.show', compact('expenditure'));
    }

    public function edit(Expenditure $expenditure): View
    {
        return view('expenditures.edit', array_merge(
            ['expenditure' => $expenditure],
            $this->formOptions($expenditure->budget_item_id, $expenditure->obligation_id)
        ));
    }

    public function update(UpdateExpenditureRequest $request, Expenditure $expenditure): RedirectResponse
    {
        $data = $request->validated();
        $budgetItem = BudgetItem::query()->findOrFail($data['budget_item_id']);

        $this->validateExpenditure($budgetItem, $data, $expenditure);

        $expenditure->update($data);

        return redirect()
            ->route('expenditures.index')
            ->with('success', 'Expenditure updated successfully.');
    }

    public function destroy(Expenditure $expenditure): RedirectResponse
    {
        $expenditure->delete();

        return redirect()
            ->route('expenditures.index')
            ->with('success', 'Expenditure deleted successfully.');
    }

    private function formOptions(?int $selectedBudgetItemId = null, ?int $selectedObligationId = null): array
    {
        return [
            'budgetItems' => BudgetItem::query()
                ->with(['agency', 'fiscalYear'])
                ->withSum('expenditures as expended_total', 'amount')
                ->orderBy('title')
                ->get(),
            'obligations' => Obligation::query()
                ->withSum('expenditures as expended_total', 'amount')
                ->orderByDesc('date_obligated')
                ->get(),
            'selectedBudgetItemId' => $selectedBudgetItemId,
            'selectedObligationId' => $selectedObligationId,
        ];
    }

    private function validateExpenditure(BudgetItem $budgetItem, array $data, ?Expenditure $except = null): void
    {
        if (! empty($data['obligation_id'])) {
            $obligation = Obligation::query()->findOrFail($data['obligation_id']);

            if ($obligation->budget_item_id !== $budgetItem->id) {
                throw ValidationException::withMessages([
                    'obligation_id' => 'The selected obligation does not belong to this budget item.',
                ]);
            }

            $existingExpended = $obligation->expenditures()
                ->when($except, fn ($query) => $query->whereKeyNot($except->id))
                ->sum('amount');

            if ($existingExpended + (float) $data['amount'] > $obligation->amount) {
                throw ValidationException::withMessages([
                    'amount' => 'Expenditure amount exceeds the unexpended balance of the selected obligation.',
                ]);
            }
        }

        $existingBudgetExpended = $budgetItem->expenditures()
            ->when($except, fn ($query) => $query->whereKeyNot($except->id))
            ->sum('amount');

        if ($existingBudgetExpended + (float) $data['amount'] > $budgetItem->released_amount) {
            throw ValidationException::withMessages([
                'amount' => 'Expenditure amount exceeds the released funds available for this budget item.',
            ]);
        }
    }
}
