<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'Admin',
            'email' => env('ADMIN_EMAIL', 'admin@ellsiax.test'),
            'password' => env('ADMIN_PASSWORD', 'Admin@12345'),
        ]);

        User::factory()->count(10)->create();
    }
}
