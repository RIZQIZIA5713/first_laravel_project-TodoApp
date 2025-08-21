<?php

namespace Database\Factories;

use App\Models\TodoCategory;
use App\Models\TodoList;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TodoList>
 */
class TodoListFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "todo"=> $this->faker->text(20),
            "keterangan"=> $this->faker->text(20),
            "done"=> $this->faker->boolean(),
            "user_id"=> User::inRandomOrder()->first()->id,
            "category_id"=> TodoCategory::inRandomOrder()->first()->id,
        ];
    }
}
