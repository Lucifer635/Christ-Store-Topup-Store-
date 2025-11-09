<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Game;
use App\Models\Category;
use App\Models\Product;
use App\Models\PromoCode;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create Admin User - Gunakan firstOrCreate agar tidak error jika sudah ada
        User::firstOrCreate(
            ['email' => 'admin@christstore.com'],
            [
                'name' => 'Admin Christ Store',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Create Regular User - Gunakan firstOrCreate agar tidak error jika sudah ada
        User::firstOrCreate(
            ['email' => 'user@christstore.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );

        // Create Games
        $games = [
            [
                'name' => 'Mobile Legends',
                'developer' => 'Moonton',
                'description' => 'Mobile Legends: Bang Bang adalah game MOBA 5v5 yang dirancang untuk pemain mobile.',
                'is_active' => true
            ],
            [
                'name' => 'Free Fire',
                'developer' => 'Garena',
                'description' => 'Free Fire adalah game battle royale yang seru dan mendebarkan.',
                'is_active' => true
            ],
            [
                'name' => 'PUBG Mobile',
                'developer' => 'Tencent',
                'description' => 'PlayerUnknown\'s Battlegrounds Mobile - pengalaman battle royale terbaik di mobile.',
                'is_active' => true
            ],
            [
                'name' => 'Genshin Impact',
                'developer' => 'miHoYo',
                'description' => 'Game action RPG open-world yang menakjubkan dengan grafis memukau.',
                'is_active' => true
            ],
            [
                'name' => 'Valorant',
                'developer' => 'Riot Games',
                'description' => 'Tactical shooter 5v5 karakter-based dari Riot Games.',
                'is_active' => true
            ],
            [
                'name' => 'Call of Duty Mobile',
                'developer' => 'Activision',
                'description' => 'Pengalaman Call of Duty klasik dalam genggaman Anda.',
                'is_active' => true
            ],
        ];

        foreach ($games as $gameData) {
            Game::firstOrCreate(
                ['name' => $gameData['name']],
                $gameData
            );
        }

        // Create Categories
        $categories = [
            ['name' => 'Diamonds', 'slug' => 'diamonds'],
            ['name' => 'UC', 'slug' => 'uc'],
            ['name' => 'Genesis Crystals', 'slug' => 'genesis-crystals'],
            ['name' => 'VP', 'slug' => 'vp'],
            ['name' => 'CP', 'slug' => 'cp'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }

        // Create Products
        $products = [
            // Mobile Legends
            ['game_id' => 1, 'category_id' => 1, 'name' => '86 Diamonds', 'price' => 20000, 'item_code' => 'ML86'],
            ['game_id' => 1, 'category_id' => 1, 'name' => '172 Diamonds', 'price' => 40000, 'item_code' => 'ML172'],
            ['game_id' => 1, 'category_id' => 1, 'name' => '257 Diamonds', 'price' => 60000, 'item_code' => 'ML257'],
            ['game_id' => 1, 'category_id' => 1, 'name' => '344 Diamonds', 'price' => 80000, 'item_code' => 'ML344'],
            ['game_id' => 1, 'category_id' => 1, 'name' => '429 Diamonds', 'price' => 100000, 'item_code' => 'ML429'],
            
            // Free Fire
            ['game_id' => 2, 'category_id' => 2, 'name' => '50 UC', 'price' => 15000, 'item_code' => 'FF50'],
            ['game_id' => 2, 'category_id' => 2, 'name' => '100 UC', 'price' => 30000, 'item_code' => 'FF100'],
            ['game_id' => 2, 'category_id' => 2, 'name' => '310 UC', 'price' => 75000, 'item_code' => 'FF310'],
            ['game_id' => 2, 'category_id' => 2, 'name' => '520 UC', 'price' => 120000, 'item_code' => 'FF520'],
            
            // PUBG Mobile
            ['game_id' => 3, 'category_id' => 2, 'name' => '60 UC', 'price' => 18000, 'item_code' => 'PUBG60'],
            ['game_id' => 3, 'category_id' => 2, 'name' => '325 UC', 'price' => 90000, 'item_code' => 'PUBG325'],
            ['game_id' => 3, 'category_id' => 2, 'name' => '660 UC', 'price' => 180000, 'item_code' => 'PUBG660'],
            
            // Genshin Impact
            ['game_id' => 4, 'category_id' => 3, 'name' => '60 Genesis Crystals', 'price' => 25000, 'item_code' => 'GI60'],
            ['game_id' => 4, 'category_id' => 3, 'name' => '330 Genesis Crystals', 'price' => 125000, 'item_code' => 'GI330'],
            ['game_id' => 4, 'category_id' => 3, 'name' => '1090 Genesis Crystals', 'price' => 375000, 'item_code' => 'GI1090'],
            
            // Valorant
            ['game_id' => 5, 'category_id' => 4, 'name' => '125 VP', 'price' => 20000, 'item_code' => 'VAL125'],
            ['game_id' => 5, 'category_id' => 4, 'name' => '420 VP', 'price' => 60000, 'item_code' => 'VAL420'],
            ['game_id' => 5, 'category_id' => 4, 'name' => '700 VP', 'price' => 100000, 'item_code' => 'VAL700'],
            
            // Call of Duty Mobile
            ['game_id' => 6, 'category_id' => 5, 'name' => '80 CP', 'price' => 15000, 'item_code' => 'COD80'],
            ['game_id' => 6, 'category_id' => 5, 'name' => '400 CP', 'price' => 75000, 'item_code' => 'COD400'],
            ['game_id' => 6, 'category_id' => 5, 'name' => '1000 CP', 'price' => 180000, 'item_code' => 'COD1000'],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(
                ['item_code' => $product['item_code']],
                array_merge($product, [
                    'description' => 'Top up ' . $product['name'] . ' for ' . Game::find($product['game_id'])->name,
                    'stock' => 100,
                    'is_active' => true,
                ])
            );
        }

        $this->command->info('Database seeded successfully!');
        $this->command->info('Admin Login: admin@christstore.com / password');
        $this->command->info('User Login: user@christstore.com / password');
    

        // Create Promo Codes
        $promoCodes = [
            [
                'code' => 'WELCOME10',
                'type' => 'percentage',
                'value' => 10,
                'min_order' => 50000,
                'max_uses' => 100,
                'used_count' => 0,
                'valid_from' => Carbon::now()->subDays(1),
                'valid_until' => Carbon::now()->addDays(30),
                'is_active' => true,
            ],
            [
                'code' => 'DISKON15',
                'type' => 'percentage', 
                'value' => 15,
                'min_order' => 100000,
                'max_uses' => 50,
                'used_count' => 0,
                'valid_from' => Carbon::now()->subDays(1),
                'valid_until' => Carbon::now()->addDays(15),
                'is_active' => true,
            ],
            [
                'code' => 'HEMAT20',
                'type' => 'percentage',
                'value' => 20,
                'min_order' => 150000,
                'max_uses' => 25,
                'used_count' => 0,
                'valid_from' => Carbon::now()->subDays(1),
                'valid_until' => Carbon::now()->addDays(7),
                'is_active' => true,
            ],
            [
                'code' => 'CASHBACK5000',
                'type' => 'fixed',
                'value' => 5000,
                'min_order' => 30000,
                'max_uses' => 200,
                'used_count' => 0,
                'valid_from' => Carbon::now()->subDays(1),
                'valid_until' => Carbon::now()->addDays(60),
                'is_active' => true,
            ],
            [
                'code' => 'GRANDOPENING',
                'type' => 'fixed',
                'value' => 10000,
                'min_order' => 75000,
                'max_uses' => 1000,
                'used_count' => 0,
                'valid_from' => Carbon::now()->subDays(1),
                'valid_until' => Carbon::now()->addDays(90),
                'is_active' => true,
            ]
        ];

        foreach ($promoCodes as $promoCode) {
            PromoCode::create($promoCode);
        }
    }
}