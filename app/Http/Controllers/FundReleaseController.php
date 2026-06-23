<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFundReleaseRequest;
use App\Http\Requests\UpdateFundReleaseRequest;
use App\Models\Agency;
use App\Models\BudgetItem;
use App\Models\FundRelease;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class FundReleaseController extends Controller
{
    public function index(Request $request): View
    {
        $fundReleases = FundRelease::query()
            ->with(['budgetItem.agency', 'budgetItem.fiscalYear', 'releaser'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(function ($builder) use ($search) {
                    $builder->where('reference_no', 'like', '%'.$search.'%')
                        ->orWhereHas('budgetItem', fn ($q) => $q->where('title', 'like', '%'.$search.'%'));
                });
            })
            ->when($request->filled('agency_id'), function ($query) use ($request) {
                $query->whereHas('budgetItem', fn ($q) => $q->where('agency_id', $request->integer('agency_id')));
            })
            ->when($request->filled('release_type'), fn ($query) => $query->where('release_type', $request->string('release_type')))
            ->when($request->filled('budget_item_id'), fn ($query) => $query->where('budget_item_id', $request->integer('budget_item_id')))
            ->latest('released_at')
            ->paginate(10)
            ->withQueryString();

        return view('fund-releases.index', [
            'fundReleases' => $fundReleases,
            'agencies' => Agency::query()->orderBy('name')->get(),
            'budgetItems' => BudgetItem::query()->with('agency')->orderBy('title')->get(),
            'releaseTypes' => ['allotment', 'obligation', 'disbursement'],
        ]);
    }

    public function create(Request $request): View
    {
        return view('fund-releases.create', $this->formOptions($request->integer('budget_item_id') ?: null));
    }

    public function store(StoreFundReleaseRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $budgetItem = BudgetItem::query()->findOrFail($data['budget_item_id']);

        $this->ensureAmountWithinBudget($budgetItem, (float) $data['amount']);

        DB::transaction(function () use ($data, $request, $budgetItem) {
            FundRelease::query()->create([
                ...$data,
                'released_by' => $request->user()->id,
            ]);

            $this->syncReleasedAmount($budgetItem);
        });

        return redirect()
            ->route('fund-releases.index')
            ->with('success', 'Fund release recorded successfully.');
    }

    public function show(FundRelease $fundRelease): View
    {
        $fundRelease->load(['budgetItem.agency', 'budgetItem.fiscalYear', 'budgetItem.category', 'releaser']);

        return view('fund-releases.show', compact('fundRelease'));
    }

    public function edit(FundRelease $fundRelease): View
    {
        return view('fund-releases.edit', array_merge(
            ['fundRelease' => $fundRelease],
            $this->formOptions($fundRelease->budget_item_id)
        ));
    }

    public function update(UpdateFundReleaseRequest $request, FundRelease $fundRelease): RedirectResponse
    {
        $data = $request->validated();
        $budgetItem = BudgetItem::query()->findOrFail($data['budget_item_id']);

        $this->ensureAmountWithinBudget($budgetItem, (float) $data['amount'], $fundRelease);

        DB::transaction(function () use ($data, $fundRelease, $budgetItem) {
            $previousBudgetItemId = $fundRelease->budget_item_id;

            $fundRelease->update($data);

            $this->syncReleasedAmount($budgetItem);

            if ($previousBudgetItemId !== $budgetItem->id) {
                $this->syncReleasedAmount(BudgetItem::query()->findOrFail($previousBudgetItemId));
            }
        });

        return redirect()
            ->route('fund-releases.index')
            ->with('success', 'Fund release updated successfully.');
    }

    public function destroy(FundRelease $fundRelease): RedirectResponse
    {
        $budgetItem = $fundRelease->budgetItem;

        DB::transaction(function () use ($fundRelease, $budgetItem) {
            $fundRelease->delete();
            $this->syncReleasedAmount($budgetItem);
        });

        return redirect()
            ->route('fund-releases.index')
            ->with('success', 'Fund release deleted successfully.');
    }

    private function formOptions(?int $selectedBudgetItemId = null): array
    {
        return [
            'budgetItems' => BudgetItem::query()
                ->with(['agency', 'fiscalYear'])
                ->orderBy('title')
                ->get(),
            'releaseTypes' => ['allotment', 'obligation', 'disbursement'],
            'selectedBudgetItemId' => $selectedBudgetItemId,
        ];
    }

    private function ensureAmountWithinBudget(BudgetItem $budgetItem, float $amount, ?FundRelease $except = null): void
    {
        $existingReleased = $budgetItem->fundReleases()
            ->when($except, fn ($query) => $query->whereKeyNot($except->id))
            ->sum('amount');

        if ($existingReleased + $amount > $budgetItem->approved_amount) {
            throw ValidationException::withMessages([
                'amount' => 'Release amount exceeds the remaining budget for this item.',
            ]);
        }
    }

    private function syncReleasedAmount(BudgetItem $budgetItem): void
    {
        $budgetItem->update([
            'released_amount' => $budgetItem->fundReleases()->sum('amount'),
        ]);
    }
}
