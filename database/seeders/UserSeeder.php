<?php

namespace Database\Seeders;

use App\Models\Agency;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::query()->where('name', 'admin')->firstOrFail();
        $agency = Agency::query()->where('code', 'DBM')->firstOrFail();

        User::query()->firstOrCreate(
            ['email' => 'admin@govbudget.local'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('password'),
                'role_id' => $adminRole->id,
                'agency_id' => $agency->id,
                'email_verified_at' => now(),
            ]
        );
    }
}
