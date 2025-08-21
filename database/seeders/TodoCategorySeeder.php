<?php

namespace Database\Seeders;

use App\Models\TodoCategory;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TodoCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TodoCategory::create([
            "name"=> "Game",
            "user_id"=> User::inRandomOrder()->first()->id,
        ]);
        
        TodoCategory::create([
            "name"=> "Kuliah",
            "user_id"=> User::inRandomOrder()->first()->id,
        ]);

        TodoCategory::create([
            "name"=> "Nugas",
            "user_id"=> User::inRandomOrder()->first()->id,
        ]);

        TodoCategory::create([
            "name"=> "Konten",
            "user_id"=> User::inRandomOrder()->first()->id,
        ]);

        TodoCategory::create([
            "name"=> "Mentoring",
            "user_id"=> User::inRandomOrder()->first()->id,
        ]);
    }
}
