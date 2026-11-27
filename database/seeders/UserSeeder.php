<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'username'  => 'kylesueee',
            'full_name' => 'Andrei Dionio',
            'email'     => 'kddionio@fit.edu.ph',
        ]);
    }
}