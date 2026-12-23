<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@visa-work.test')],
            ['name' => 'Visa Work Administrator', 'password' => env('ADMIN_PASSWORD', 'VisaWork@2026!'), 'is_admin' => true]
        );
    }
}
