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
            'email' => config('admin.email'),
            'password' => config('admin.password'),
        ]);

        User::factory()->count(10)->create();
    }
}
