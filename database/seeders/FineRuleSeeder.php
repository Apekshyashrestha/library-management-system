<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\FineRule;
use App\Models\ItemCategory;

class FineRuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing categories
        $categories = ItemCategory::all();

        // Define default fine rules for each category
        $rules = [
            'Reference' => 15,      // Reference books: 15 Rs/day
            'Fiction' => 5,         // Fiction: 5 Rs/day
            'Science' => 10,        // Science: 10 Rs/day
            'History' => 8,         // History: 8 Rs/day
            'Art' => 7,             // Art: 7 Rs/day
            'Technology' => 12,     // Technology: 12 Rs/day
        ];

        foreach ($categories as $category) {
            // Check if rule already exists for this category
            if (FineRule::where('category_id', $category->id)->exists()) {
                echo "Rule already exists for category: {$category->name}\n";
                continue;
            }

            // Assign default fine based on category name, or use 5 Rs as default
            $finePerDay = $rules[$category->name] ?? 5;

            FineRule::create([
                'category_id' => $category->id,
                'fine_per_day' => $finePerDay,
                'description' => "Default fine rate for {$category->name} books",
            ]);

            echo "Created fine rule for category: {$category->name} ({$finePerDay} Rs/day)\n";
        }
    }
}
