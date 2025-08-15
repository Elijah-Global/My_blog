<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Technology',
                'description' => 'Latest technology news, reviews, and insights',
                'slug' => 'technology',
            ],
            [
                'name' => 'Business',
                'description' => 'Business strategies, entrepreneurship, and market analysis',
                'slug' => 'business',
            ],
            [
                'name' => 'Health & Fitness',
                'description' => 'Health tips, fitness routines, and wellness advice',
                'slug' => 'health-fitness',
            ],
            [
                'name' => 'Travel',
                'description' => 'Travel guides, destinations, and adventure stories',
                'slug' => 'travel',
            ],
            [
                'name' => 'Food & Cooking',
                'description' => 'Recipes, cooking tips, and culinary experiences',
                'slug' => 'food-cooking',
            ],
            [
                'name' => 'Lifestyle',
                'description' => 'Lifestyle tips, personal development, and daily living',
                'slug' => 'lifestyle',
            ],
            [
                'name' => 'Education',
                'description' => 'Educational content, learning resources, and study tips',
                'slug' => 'education',
            ],
            [
                'name' => 'Entertainment',
                'description' => 'Movies, music, books, and entertainment industry news',
                'slug' => 'entertainment',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
