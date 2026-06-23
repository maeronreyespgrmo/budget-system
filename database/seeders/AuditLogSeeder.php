<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Seeder;

class AuditLogSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@govbudget.local')->first();

        if (! $admin) {
            return;
        }

        AuditLog::query()->firstOrCreate(
            [
                'action' => 'login',
                'table_name' => 'users',
                'record_id' => $admin->id,
                'created_at' => now()->subDay(),
            ],
            [
                'user_id' => $admin->id,
                'old_values' => null,
                'new_values' => [
                    'email' => $admin->email,
                    'ip_address' => '127.0.0.1',
                ],
            ]
        );
    }
}
