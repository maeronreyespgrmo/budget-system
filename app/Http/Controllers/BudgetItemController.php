<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBudgetItemRequest;
use App\Http\Requests\UpdateBudgetItemRequest;
use App\Models\Agency;
use App\Models\BudgetCategory;
use App\Models\BudgetItem;
use App\Models\FiscalYear;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BudgetItemController extends Controller
{
    public function index(Request $request): View
    {
        $budgetItems = BudgetItem::query()
            ->with(['agency', 'category', 'fiscalYear', 'creator'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('title', 'like', '%'.$request->string('search').'%');
            })
            ->when($request->filled('agency_id'), fn ($query) => $query->where('agency_id', $request->integer('agency_id')))
            ->when($request->filled('fiscal_year_id'), fn ($query) => $query->where('fiscal_year_id', $request->integer('fiscal_year_id')))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('budget-items.index', [
            'budgetItems' => $budgetItems,
            'agencies' => Agency::query()->orderBy('name')->get(),
            'fiscalYears' => FiscalYear::query()->orderByDesc('year')->get(),
            'statuses' => ['draft', 'submitted', 'approved', 'rejected'],
        ]);
    }

    public function create(): View
    {
        return view('budget-items.create', $this->formOptions());
    }

    public function store(StoreBudgetItemRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['created_by'] = $request->user()->id;
        $data['released_amount'] = 0;

        if ($data['status'] === 'approved') {
            $data['approved_by'] = $request->user()->id;
        }

        BudgetItem::query()->create($data);

        return redirect()
            ->route('budget-items.index')
            ->with('success', 'Budget item created successfully.');
    }

    public function show(BudgetItem $budgetItem): View
    {
        $budgetItem->load([
            'agency',
            'category',
            'fiscalYear',
            'creator',
            'approver',
            'approvals.approver',
            'fundReleases.releaser',
            'obligations.obliger',
            'expenditures.creator',
        ]);

        return view('budget-items.show', compact('budgetItem'));
    }

    public function edit(BudgetItem $budgetItem): View
    {
        return view('budget-items.edit', array_merge(
            ['budgetItem' => $budgetItem],
            $this->formOptions()
        ));
    }

    public function update(UpdateBudgetItemRequest $request, BudgetItem $budgetItem): RedirectResponse
    {
        $data = $request->validated();

        if ($data['status'] === 'approved' && $budgetItem->status !== 'approved') {
            $data['approved_by'] = $request->user()->id;
        }

        if ($data['status'] !== 'approved') {
            $data['approved_by'] = null;
        }

        $budgetItem->update($data);

        return redirect()
            ->route('budget-items.index')
            ->with('success', 'Budget item updated successfully.');
    }

    public function destroy(BudgetItem $budgetItem): RedirectResponse
    {
        if ($budgetItem->fundReleases()->exists()
            || $budgetItem->obligations()->exists()
            || $budgetItem->expenditures()->exists()) {
            return redirect()
                ->route('budget-items.index')
                ->with('error', 'Cannot delete a budget item with existing releases, obligations, or expenditures.');
        }

        $budgetItem->delete();

        return redirect()
            ->route('budget-items.index')
            ->with('success', 'Budget item deleted successfully.');
    }

    private function formOptions(): array
    {
        return [
            'agencies' => Agency::query()->orderBy('name')->get(),
            'fiscalYears' => FiscalYear::query()->orderByDesc('year')->get(),
            'categories' => BudgetCategory::query()->orderBy('name')->get(),
            'statuses' => ['draft', 'submitted', 'approved', 'rejected'],
        ];
    }
}
