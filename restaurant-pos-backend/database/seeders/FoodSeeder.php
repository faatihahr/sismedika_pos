<?php

namespace Database\Seeders;

use App\Models\Food;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FoodSeeder extends Seeder
{
    public function run(): void
    {
        $foods = [
            ['name' => 'Caesar Salad', 'description' => 'Fresh romaine lettuce with caesar dressing and croutons', 'price' => 12.99, 'category' => 'appetizers'],
            ['name' => 'Buffalo Wings', 'description' => 'Spicy chicken wings with blue cheese dip', 'price' => 14.99, 'category' => 'appetizers'],
            ['name' => 'Mozzarella Sticks', 'description' => 'Breaded mozzarella sticks with marinara sauce', 'price' => 8.99, 'category' => 'appetizers'],
            ['name' => 'Spinach Artichoke Dip', 'description' => 'Creamy spinach and artichoke dip with tortilla chips', 'price' => 10.99, 'category' => 'appetizers'],
            
            ['name' => 'Grilled Salmon', 'description' => 'Fresh Atlantic salmon with lemon butter sauce', 'price' => 24.99, 'category' => 'main_course'],
            ['name' => 'Ribeye Steak', 'description' => '12oz ribeye steak with mashed potatoes', 'price' => 32.99, 'category' => 'main_course'],
            ['name' => 'Chicken Alfredo', 'description' => 'Fettuccine pasta with creamy alfredo sauce and grilled chicken', 'price' => 18.99, 'category' => 'main_course'],
            ['name' => 'Vegetable Stir Fry', 'description' => 'Mixed vegetables with teriyaki sauce over rice', 'price' => 16.99, 'category' => 'main_course'],
            
            ['name' => 'Chocolate Cake', 'description' => 'Rich chocolate cake with vanilla frosting', 'price' => 7.99, 'category' => 'desserts'],
            ['name' => 'Ice Cream Sundae', 'description' => 'Vanilla ice cream with chocolate sauce and toppings', 'price' => 5.99, 'category' => 'desserts'],
            ['name' => 'Apple Pie', 'description' => 'Traditional apple pie with cinnamon and vanilla ice cream', 'price' => 6.99, 'category' => 'desserts'],
            
            ['name' => 'Coffee', 'description' => 'Freshly brewed coffee', 'price' => 3.99, 'category' => 'beverages'],
            ['name' => 'Orange Juice', 'description' => 'Fresh squeezed orange juice', 'price' => 4.99, 'category' => 'beverages'],
            ['name' => 'Soda', 'description' => 'Coca-Cola, Pepsi, or Sprite', 'price' => 2.99, 'category' => 'beverages'],
            ['name' => 'Lemonade', 'description' => 'Fresh lemonade with mint', 'price' => 3.49, 'category' => 'beverages'],
            
            ['name' => 'Greek Salad', 'description' => 'Mixed greens with feta cheese, olives, and Greek dressing', 'price' => 11.99, 'category' => 'salads'],
            ['name' => 'Caprese Salad', 'description' => 'Fresh tomatoes, mozzarella, and basil with balsamic glaze', 'price' => 10.99, 'category' => 'salads'],
        ];

        foreach ($foods as $food) {
            Food::create($food);
        }
    }
}
