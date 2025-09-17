<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::create([
            'name' => 'iPhone',
            'branch_id' => 1,
        ]);
        Category::create([

            'branch_id' => 1,
            'name' => 'Airpods',
        ]);
    }
}
