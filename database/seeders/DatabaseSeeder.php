<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $password = env('ADMIN_PASSWORD');
        if (! is_string($password) || $password === '') {
            return;
        }

        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@aurora-lunaria.example')],
            [
                'name' => 'Aurora Guild Administrator',
                'password' => $password,
                'is_admin' => true,
            ]
        );
    }
}
