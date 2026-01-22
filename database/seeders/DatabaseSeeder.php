<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Admin;
use App\Models\Category;
use App\Models\MenuItem;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Signature Coffee', 'slug' => 'signature-coffee', 'display_order' => 1],
            ['name' => 'Cold Sips', 'slug' => 'cold-sips', 'display_order' => 2],
            ['name' => 'Tea & Alts', 'slug' => 'tea-alts', 'display_order' => 3],
            ['name' => 'Pastries', 'slug' => 'pastries', 'display_order' => 4],
            ['name' => 'Seasonal', 'slug' => 'seasonal', 'display_order' => 5],
        ];

        $categoryMap = [];

        foreach ($categories as $category) {
            $model = Category::updateOrCreate(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'display_order' => $category['display_order'],
                ]
            );
            $categoryMap[$category['slug']] = $model->id;
        }

        $menuItems = [
            [
                'name' => 'House Flat White',
                'category_slug' => 'signature-coffee',
                'description' => 'Silky double ristretto with whole milk, a touch of panela for balance.',
                'price' => 5.20,
                'dietary_tags' => ['dairy'],
                'is_featured' => true,
                'image' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'name' => 'Single Origin Pour Over',
                'category_slug' => 'signature-coffee',
                'description' => 'Rotating Sydney roaster single origin, hand-brewed to order.',
                'price' => 6.50,
                'dietary_tags' => ['single-origin'],
                'is_featured' => true,
                'image' => 'https://images.unsplash.com/photo-1436491911682-72ab1d398f59?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'name' => 'Spiced Mocha',
                'category_slug' => 'seasonal',
                'description' => 'Dark cocoa, house espresso, cardamom syrup, oat milk, cinnamon dust.',
                'price' => 6.00,
                'dietary_tags' => ['vegan'],
                'is_featured' => true,
                'image' => 'https://images.unsplash.com/photo-1447933601403-0c6688de566e?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'name' => 'Vanilla Oat Latte',
                'category_slug' => 'tea-alts',
                'description' => 'Madagascar vanilla bean syrup, espresso, creamy oat milk.',
                'price' => 5.80,
                'dietary_tags' => ['vegan'],
                'image' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'name' => 'Honeycomb Cold Brew',
                'category_slug' => 'cold-sips',
                'description' => '12-hour steep, shaken with local honeycomb and orange oils.',
                'price' => 5.90,
                'dietary_tags' => ['refreshing'],
                'is_featured' => true,
                'image' => 'https://images.unsplash.com/photo-1517705008128-361805f42e86?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'name' => 'Iced Matcha Tonic',
                'category_slug' => 'tea-alts',
                'description' => 'Ceremonial matcha over native lemon myrtle tonic, shaken cold.',
                'price' => 6.10,
                'dietary_tags' => ['vegan', 'caffeine-light'],
                'image' => 'https://images.unsplash.com/photo-1527169402691-feff5539e52c?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'name' => 'Orange Blossom Iced Tea',
                'category_slug' => 'cold-sips',
                'description' => 'Black tea, orange blossom syrup, lime, mint, crushed ice.',
                'price' => 4.80,
                'dietary_tags' => ['caffeine-light'],
                'image' => 'https://images.unsplash.com/photo-1497534446932-c925b458314e?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'name' => 'Butter Croissant',
                'category_slug' => 'pastries',
                'description' => 'Baked daily, Normandy butter, flaky and warm.',
                'price' => 4.20,
                'dietary_tags' => ['vegetarian'],
                'image' => 'https://images.unsplash.com/photo-1509365465985-25d11c17e812?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'name' => 'Almond Croissant',
                'category_slug' => 'pastries',
                'description' => 'Frangipane filling, toasted almonds, dusted sugar.',
                'price' => 5.40,
                'dietary_tags' => ['contains-nuts'],
                'image' => 'https://images.unsplash.com/photo-1467003909585-2f8a72700288?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'name' => 'Lemon Myrtle Loaf',
                'category_slug' => 'pastries',
                'description' => 'Zesty lemon loaf with native myrtle glaze.',
                'price' => 4.90,
                'dietary_tags' => ['vegetarian'],
                'image' => 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=900&q=80',
            ],
        ];

        foreach ($menuItems as $item) {
            $slug = Str::slug($item['name']);
            MenuItem::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $categoryMap[$item['category_slug']],
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'dietary_tags' => $item['dietary_tags'] ?? [],
                    'is_featured' => $item['is_featured'] ?? false,
                    'is_active' => $item['is_active'] ?? true,
                    'image' => $item['image'] ?? null,
                ]
            );
        }

        Admin::updateOrCreate(
            ['email' => 'admin@beanbloom.com'],
            [
                'name' => 'Bean & Bloom Admin',
                'password' => Hash::make('brewstrong'),
            ]
        );
    }
}
