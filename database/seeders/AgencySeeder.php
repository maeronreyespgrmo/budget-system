<?php

namespace Database\Seeders;

use App\Models\Agency;
use Illuminate\Database\Seeder;

class AgencySeeder extends Seeder
{
    public function run(): void
    {
        $agencies = [
            ['code' => 'DBM', 'name' => 'Department of Budget and Management'],
            ['code' => 'DPWH', 'name' => 'Department of Public Works and Highways'],
            ['code' => 'DOH', 'name' => 'Department of Health'],
            ['code' => 'DepEd', 'name' => 'Department of Education'],
        ];

        foreach ($agencies as $agency) {
            Agency::query()->firstOrCreate(
                ['code' => $agency['code']],
                ['name' => $agency['name']]
            );
        }
    }
}
