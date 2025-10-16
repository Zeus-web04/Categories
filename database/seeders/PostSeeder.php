<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Make sure you have some categories first
        $categories = \App\Models\Category::all();

        // Create 20 posts, each assigned a random category
        \App\Models\PostTag::factory(20)->create()->each(function ($post) use ($categories) {
            $post->category_id = $categories->random()->id;
            $post->save();
        });
    }
}
