<?php

namespace Database\Seeders;

use App\Models\FiscalYear;
use Illuminate\Database\Seeder;

class FiscalYearSeeder extends Seeder
{
    public function run(): void
    {
        FiscalYear::query()->firstOrCreate(
            ['year' => 2026],
            [
                'status' => 'open',
                'start_date' => '2026-01-01',
                'end_date' => '2026-12-31',
            ]
        );
    }
}
