<?php

namespace Database\Seeders;

use App\Modules\Category\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $tree = [
            'electronics' => ['Electronics', ['phones' => 'Phones', 'laptops' => 'Laptops', 'tablets' => 'Tablets', 'accessories' => 'Accessories']],
            'fashion' => ['Fashion', ['mens-fashion' => "Men's Fashion", 'womens-fashion' => "Women's Fashion", 'shoes' => 'Shoes', 'bags' => 'Bags']],
            'home-living' => ['Home & Living', ['furniture' => 'Furniture', 'home-appliances' => 'Home Appliances']],
            'vehicles' => ['Vehicles', ['cars' => 'Cars', 'motorcycles' => 'Motorcycles']],
            'sports-hobbies' => ['Sports & Hobbies', []],
            'books' => ['Books', []],
            'baby-kids' => ['Baby & Kids', []],
            'others' => ['Others', []],
        ];

        $sort = 0;

        foreach ($tree as $slug => [$name, $children]) {
            $parent = Category::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'parent_id' => null,
                    'name' => $name,
                    'sort_order' => $sort++,
                    'is_active' => true,
                ],
            );

            $childSort = 0;

            foreach ($children as $childSlug => $childName) {
                Category::query()->updateOrCreate(
                    ['slug' => $childSlug],
                    [
                        'parent_id' => $parent->id,
                        'name' => $childName,
                        'sort_order' => $childSort++,
                        'is_active' => true,
                    ],
                );
            }
        }
    }
}
