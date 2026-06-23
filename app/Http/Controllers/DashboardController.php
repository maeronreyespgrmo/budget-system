<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use App\Models\BudgetItem;
use App\Models\Expenditure;
use App\Models\FiscalYear;
use App\Models\FundRelease;
use App\Models\Obligation;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $currentFiscalYear = FiscalYear::query()
            ->where('status', 'open')
            ->orderByDesc('year')
            ->first();

        $budgetQuery = BudgetItem::query();

        if ($currentFiscalYear) {
            $budgetQuery->where('fiscal_year_id', $currentFiscalYear->id);
        }

        $stats = [
            'agencies' => Agency::query()->count(),
            'users' => User::query()->count(),
            'budget_items' => (clone $budgetQuery)->count(),
            'approved_budget' => (clone $budgetQuery)->sum('approved_amount'),
            'released_funds' => (clone $budgetQuery)->sum('released_amount'),
            'obligations' => Obligation::query()->count(),
            'expenditures' => Expenditure::query()->count(),
            'total_expenditures' => Expenditure::query()->sum('amount'),
        ];

        $stats['remaining_budget'] = $stats['approved_budget'] - $stats['released_funds'];

        $budgetByStatus = (clone $budgetQuery)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $recentBudgetItems = BudgetItem::query()
            ->with(['agency', 'category', 'fiscalYear', 'creator'])
            ->when($currentFiscalYear, fn ($query) => $query->where('fiscal_year_id', $currentFiscalYear->id))
            ->latest()
            ->limit(8)
            ->get();

        $recentReleases = FundRelease::query()
            ->with(['budgetItem.agency', 'releaser'])
            ->latest('released_at')
            ->limit(6)
            ->get();

        return view('dashboard.index', compact(
            'currentFiscalYear',
            'stats',
            'budgetByStatus',
            'recentBudgetItems',
            'recentReleases',
        ));
    }
}
