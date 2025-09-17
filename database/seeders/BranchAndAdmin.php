<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class BranchAndUserSeeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::create([
            'name' => 'Phnom Penh',
            'phone' => '11111111',
            'address' => 'Phnom Penh',
        ]);

        User::create([
            'branch_id' => $branch->id,
            'username' => 'admin',
            'role' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
        ]);

    }
}
