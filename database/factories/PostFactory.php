<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Category;
use App\Models\User; // assuming you have a User model
use Illuminate\Support\Str;

class PostFactory extends Factory
{
    protected $model = \App\Models\PostTag::class;

    public function definition()
    {
        $title = $this->faker->sentence();

        return [
            'user_id' => User::factory(),          // Creates a new user or use existing
            'category_id' => Category::factory(), // Creates a new category or use existing
            'title' => $title,
            'content' => $this->faker->paragraphs(3, true),
            // Optionally add slug or other fields
        ];
    }
}
