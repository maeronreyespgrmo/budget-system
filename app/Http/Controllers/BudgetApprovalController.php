<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBudgetApprovalRequest;
use App\Http\Requests\UpdateBudgetApprovalRequest;
use App\Models\Agency;
use App\Models\BudgetApproval;
use App\Models\BudgetItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BudgetApprovalController extends Controller
{
    public function index(Request $request): View
    {
        $approvals = BudgetApproval::query()
            ->with(['budgetItem.agency', 'budgetItem.fiscalYear', 'approver'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(function ($builder) use ($search) {
                    $builder->where('remarks', 'like', '%'.$search.'%')
                        ->orWhereHas('budgetItem', fn ($q) => $q->where('title', 'like', '%'.$search.'%'));
                });
            })
            ->when($request->filled('agency_id'), function ($query) use ($request) {
                $query->whereHas('budgetItem', fn ($q) => $q->where('agency_id', $request->integer('agency_id')));
            })
            ->when($request->filled('budget_item_id'), fn ($query) => $query->where('budget_item_id', $request->integer('budget_item_id')))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->latest('approved_at')
            ->paginate(10)
            ->withQueryString();

        return view('approvals.index', [
            'approvals' => $approvals,
            'agencies' => Agency::query()->orderBy('name')->get(),
            'budgetItems' => BudgetItem::query()->with('agency')->orderBy('title')->get(),
            'statuses' => ['approved', 'rejected', 'returned'],
        ]);
    }

    public function create(Request $request): View
    {
        return view('approvals.create', $this->formOptions($request->integer('budget_item_id') ?: null));
    }

    public function store(StoreBudgetApprovalRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $budgetItem = BudgetItem::query()->findOrFail($data['budget_item_id']);

        $this->ensureApprovable($budgetItem);

        DB::transaction(function () use ($data, $request, $budgetItem) {
            BudgetApproval::query()->create([
                ...$data,
                'approved_by' => $request->user()->id,
            ]);

            $this->syncBudgetItemStatus($budgetItem, $data['status'], $request->user()->id);
        });

        return redirect()
            ->route('approvals.index')
            ->with('success', 'Budget approval recorded successfully.');
    }

    public function show(BudgetApproval $budgetApproval): View
    {
        $budgetApproval->load([
            'budgetItem.agency',
            'budgetItem.fiscalYear',
            'budgetItem.category',
            'approver',
        ]);

        return view('approvals.show', compact('budgetApproval'));
    }

    public function edit(BudgetApproval $budgetApproval): View
    {
        return view('approvals.edit', array_merge(
            ['budgetApproval' => $budgetApproval],
            $this->formOptions($budgetApproval->budget_item_id)
        ));
    }

    public function update(UpdateBudgetApprovalRequest $request, BudgetApproval $budgetApproval): RedirectResponse
    {
        $data = $request->validated();
        $budgetItem = BudgetItem::query()->findOrFail($data['budget_item_id']);

        DB::transaction(function () use ($data, $request, $budgetApproval, $budgetItem) {
            $budgetApproval->update($data);
            $this->syncBudgetItemStatus($budgetItem, $data['status'], $request->user()->id);
        });

        return redirect()
            ->route('approvals.index')
            ->with('success', 'Budget approval updated successfully.');
    }

    public function destroy(BudgetApproval $budgetApproval): RedirectResponse
    {
        $budgetItem = $budgetApproval->budgetItem;

        if ($budgetApproval->status === 'approved' && $budgetItem->fundReleases()->exists()) {
            return redirect()
                ->route('approvals.index')
                ->with('error', 'Cannot delete an approval linked to a budget item with fund releases.');
        }

        DB::transaction(function () use ($budgetApproval, $budgetItem) {
            $budgetApproval->delete();

            $latestApproval = $budgetItem->approvals()->latest('approved_at')->first();

            if ($latestApproval) {
                $this->syncBudgetItemStatus($budgetItem, $latestApproval->status, $latestApproval->approved_by);
            } else {
                $budgetItem->update([
                    'status' => 'submitted',
                    'approved_by' => null,
                ]);
            }
        });

        return redirect()
            ->route('approvals.index')
            ->with('success', 'Budget approval deleted successfully.');
    }

    private function formOptions(?int $selectedBudgetItemId = null): array
    {
        return [
            'budgetItems' => BudgetItem::query()
                ->with(['agency', 'fiscalYear'])
                ->where(function ($query) use ($selectedBudgetItemId) {
                    $query->whereIn('status', ['submitted', 'draft', 'rejected']);
                    if ($selectedBudgetItemId) {
                        $query->orWhere('id', $selectedBudgetItemId);
                    }
                })
                ->orderBy('title')
                ->get(),
            'statuses' => ['approved', 'rejected', 'returned'],
            'selectedBudgetItemId' => $selectedBudgetItemId,
        ];
    }

    private function ensureApprovable(BudgetItem $budgetItem): void
    {
        if (! in_array($budgetItem->status, ['submitted', 'draft', 'rejected'], true)) {
            throw ValidationException::withMessages([
                'budget_item_id' => 'Only submitted, draft, or rejected budget items can receive a new approval action.',
            ]);
        }
    }

    private function syncBudgetItemStatus(BudgetItem $budgetItem, string $approvalStatus, int $approverId): void
    {
        $statusMap = [
            'approved' => 'approved',
            'rejected' => 'rejected',
            'returned' => 'draft',
        ];

        $budgetItem->update([
            'status' => $statusMap[$approvalStatus],
            'approved_by' => $approvalStatus === 'approved' ? $approverId : null,
        ]);
    }
}
