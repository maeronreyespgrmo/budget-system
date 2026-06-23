<?php

namespace Database\Seeders;

use App\Models\BudgetCategory;
use Illuminate\Database\Seeder;

class BudgetCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Personnel Services',
                'description' => 'Salaries, wages, and employee benefits.',
            ],
            [
                'name' => 'MOOE',
                'description' => 'Maintenance and Other Operating Expenses.',
            ],
            [
                'name' => 'Capital Outlay',
                'description' => 'Infrastructure, equipment, and capital investments.',
            ],
        ];

        foreach ($categories as $category) {
            BudgetCategory::query()->firstOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']]
            );
        }
    }
}
