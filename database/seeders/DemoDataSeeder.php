<?php

namespace Database\Seeders;

use App\Models\Agency;
use App\Models\BudgetCategory;
use App\Models\BudgetItem;
use App\Models\Expenditure;
use App\Models\FiscalYear;
use App\Models\FundRelease;
use App\Models\Obligation;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $fiscalYear = FiscalYear::query()->where('year', 2026)->firstOrFail();
        $admin = User::query()->where('email', 'admin@govbudget.local')->firstOrFail();
        $dpwh = Agency::query()->where('code', 'DPWH')->firstOrFail();
        $doh = Agency::query()->where('code', 'DOH')->firstOrFail();
        $mooe = BudgetCategory::query()->where('name', 'MOOE')->firstOrFail();
        $capital = BudgetCategory::query()->where('name', 'Capital Outlay')->firstOrFail();

        $roadProject = BudgetItem::query()->firstOrCreate(
            ['title' => 'National Road Rehabilitation Phase 1', 'fiscal_year_id' => $fiscalYear->id],
            [
                'agency_id' => $dpwh->id,
                'category_id' => $capital->id,
                'description' => 'Rehabilitation of priority national roads.',
                'approved_amount' => 50000000,
                'released_amount' => 20000000,
                'status' => 'approved',
                'created_by' => $admin->id,
                'approved_by' => $admin->id,
            ]
        );

        $medicalSupplies = BudgetItem::query()->firstOrCreate(
            ['title' => 'Medical Supplies Procurement', 'fiscal_year_id' => $fiscalYear->id],
            [
                'agency_id' => $doh->id,
                'category_id' => $mooe->id,
                'description' => 'Procurement of essential medical supplies.',
                'approved_amount' => 15000000,
                'released_amount' => 8000000,
                'status' => 'submitted',
                'created_by' => $admin->id,
            ]
        );

        FundRelease::query()->firstOrCreate(
            ['budget_item_id' => $roadProject->id, 'reference_no' => 'SARO-2026-001'],
            [
                'amount' => 20000000,
                'release_type' => 'allotment',
                'released_by' => $admin->id,
                'released_at' => now()->subDays(5),
            ]
        );

        $obligation = Obligation::query()->firstOrCreate(
            ['budget_item_id' => $roadProject->id, 'description' => 'Civil works contract obligation'],
            [
                'amount' => 12000000,
                'obligated_by' => $admin->id,
                'date_obligated' => now()->subDays(3)->toDateString(),
            ]
        );

        Expenditure::query()->firstOrCreate(
            ['budget_item_id' => $roadProject->id, 'voucher_no' => 'DV-2026-00045'],
            [
                'obligation_id' => $obligation->id,
                'amount' => 5000000,
                'payee' => 'ABC Construction Corp.',
                'date_paid' => now()->subDay()->toDateString(),
                'created_by' => $admin->id,
            ]
        );

        BudgetItem::query()->firstOrCreate(
            ['title' => 'Office Supplies Q1', 'fiscal_year_id' => $fiscalYear->id],
            [
                'agency_id' => $dpwh->id,
                'category_id' => $mooe->id,
                'description' => 'Quarterly office supplies allocation.',
                'approved_amount' => 250000,
                'released_amount' => 0,
                'status' => 'draft',
                'created_by' => $admin->id,
            ]
        );
    }
}
