<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::create([
            'name' => 'General Knowledge',
            'description' => 'General knowledge questions covering various topics'
        ]);

        Category::create([
            'name' => 'Science',
            'description' => 'Questions related to physics, chemistry, and biology'
        ]);

        Category::create([
            'name' => 'Mathematics',
            'description' => 'Mathematical problems and concepts'
        ]);

        Category::create([
            'name' => 'History',
            'description' => 'Historical events and facts'
        ]);

        Category::create([
            'name' => 'Programming',
            'description' => 'Programming languages and concepts'
        ]);
    }
}
