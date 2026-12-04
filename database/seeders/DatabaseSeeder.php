<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admin and Regular Users
        $admin = User::firstOrCreate(
            ['email' => 'admin@abdy-shop.com'],
            [
                'name' => 'Abdy Admin',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ]
        );

        $customer = User::firstOrCreate(
            ['email' => 'user@gmail.com'],
            [
                'name' => 'Serdar Myradow',
                'password' => Hash::make('password'),
                'is_admin' => false,
            ]
        );

        // 2. Categories with icons and images
        $categoriesData = [
            [
                'name' => 'Fruits & Berries',
                'slug' => 'fruits-berries',
                'icon' => '🍎',
                'image' => '/images/categories/fruits-berries.png',
                'description' => 'Fresh, organic and juicy fruits and berries harvested daily.',
            ],
            [
                'name' => 'Fresh Vegetables',
                'slug' => 'fresh-vegetables',
                'icon' => '🥦',
                'image' => '/images/categories/fresh-vegetables.png',
                'description' => 'Crisp greens, organic farm vegetables rich in vitamins.',
            ],
            [
                'name' => 'Dairy & Eggs',
                'slug' => 'dairy-eggs',
                'icon' => '🧀',
                'image' => '/images/categories/dairy-eggs.png',
                'description' => 'Farm-fresh milk, artisan cheeses, yogurts, and free-range eggs.',
            ],
            [
                'name' => 'Bakery & Pastry',
                'slug' => 'bakery-pastry',
                'icon' => '🥐',
                'image' => '/images/categories/bakery-pastry.png',
                'description' => 'Oven-fresh sourdough, traditional bread, croissants and pastries.',
            ],
            [
                'name' => 'Beverages & Juices',
                'slug' => 'beverages-juices',
                'icon' => '🧃',
                'image' => '/images/categories/beverages-juices.png',
                'description' => '100% cold-pressed juices, pure water, teas and herbal drinks.',
            ],
            [
                'name' => 'Snacks & Nuts',
                'slug' => 'snacks-nuts',
                'icon' => '🥜',
                'image' => '/images/categories/snacks-nuts.png',
                'description' => 'Healthy roasted nuts, dried fruits, granola and gourmet snacks.',
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::create($cat);
        }

        // 3. Products
        $productsData = [
            // Fruits
            [
                'category_id' => $categories['fruits-berries']->id,
                'name' => 'Organic Gala Apples',
                'slug' => 'organic-gala-apples',
                'description' => 'Crisp, sweet, and locally harvested red Gala apples. Ideal for snacks and baking.',
                'price' => 18.50,
                'image' => '/images/products/organic-gala-apples.png',
                'stock' => 85,
                'unit' => 'kg',
                'is_featured' => true,
            ],
            [
                'category_id' => $categories['fruits-berries']->id,
                'name' => 'Fresh Wild Strawberries',
                'slug' => 'fresh-wild-strawberries',
                'description' => 'Aromatic and intensely sweet mountain strawberries in biodegradable punnets.',
                'price' => 45.00,
                'image' => '/images/products/fresh-wild-strawberries.png',
                'stock' => 40,
                'unit' => 'pack',
                'is_featured' => true,
            ],
            [
                'category_id' => $categories['fruits-berries']->id,
                'name' => 'Ripe Cavendish Bananas',
                'slug' => 'ripe-cavendish-bananas',
                'description' => 'Sweet tropical bananas rich in potassium and energy. Fairtrade certified.',
                'price' => 22.00,
                'image' => '/images/products/ripe-cavendish-bananas.png',
                'stock' => 120,
                'unit' => 'kg',
                'is_featured' => false,
            ],
            [
                'category_id' => $categories['fruits-berries']->id,
                'name' => 'Sicilian Blood Oranges',
                'slug' => 'sicilian-blood-oranges',
                'description' => 'Juicy citrus bursting with vibrant ruby flesh and antioxidant-rich juice.',
                'price' => 28.00,
                'image' => '/images/products/sicilian-blood-oranges.png',
                'stock' => 60,
                'unit' => 'kg',
                'is_featured' => true,
            ],

            // Vegetables
            [
                'category_id' => $categories['fresh-vegetables']->id,
                'name' => 'Vine-Ripened Cherry Tomatoes',
                'slug' => 'vine-ripened-cherry-tomatoes',
                'description' => 'Sweet cluster cherry tomatoes grown under natural sunlight.',
                'price' => 24.50,
                'image' => '/images/products/vine-ripened-cherry-tomatoes.png',
                'stock' => 75,
                'unit' => 'kg',
                'is_featured' => true,
            ],
            [
                'category_id' => $categories['fresh-vegetables']->id,
                'name' => 'Crisp Garden Cucumbers',
                'slug' => 'crisp-garden-cucumbers',
                'description' => 'Crunchy and refreshing green cucumbers directly from greenhouses.',
                'price' => 14.00,
                'image' => '/images/products/crisp-garden-cucumbers.png',
                'stock' => 90,
                'unit' => 'kg',
                'is_featured' => false,
            ],
            [
                'category_id' => $categories['fresh-vegetables']->id,
                'name' => 'Hass Creamy Avocados',
                'slug' => 'hass-creamy-avocados',
                'description' => 'Perfect ready-to-eat buttery Hass avocados packed with healthy fats.',
                'price' => 38.00,
                'image' => '/images/products/hass-creamy-avocados.png',
                'stock' => 50,
                'unit' => 'pcs',
                'is_featured' => true,
            ],
            [
                'category_id' => $categories['fresh-vegetables']->id,
                'name' => 'Baby Spinach Leaves',
                'slug' => 'baby-spinach-leaves',
                'description' => 'Tender organic baby spinach washed and ready to toss in fresh salads.',
                'price' => 19.00,
                'image' => '/images/products/baby-spinach-leaves.png',
                'stock' => 45,
                'unit' => 'pack',
                'is_featured' => false,
            ],

            // Dairy & Eggs
            [
                'category_id' => $categories['dairy-eggs']->id,
                'name' => 'Farm Fresh Whole Milk 3.6%',
                'slug' => 'farm-fresh-whole-milk',
                'description' => 'Pure pasteurized whole milk from grass-fed cows. No additives or preservatives.',
                'price' => 16.00,
                'image' => '/images/products/farm-fresh-whole-milk.png',
                'stock' => 110,
                'unit' => 'liter',
                'is_featured' => true,
            ],
            [
                'category_id' => $categories['dairy-eggs']->id,
                'name' => 'Aged Artisan Cheddar',
                'slug' => 'aged-artisan-cheddar',
                'description' => 'Mature cheese aged for 12 months with rich, nutty and sharp flavor.',
                'price' => 62.00,
                'image' => '/images/products/aged-artisan-cheddar.png',
                'stock' => 35,
                'unit' => 'pack',
                'is_featured' => true,
            ],
            [
                'category_id' => $categories['dairy-eggs']->id,
                'name' => 'Free-Range Organic Eggs (10 pcs)',
                'slug' => 'free-range-organic-eggs',
                'description' => 'Grade-A brown eggs from pasture-raised hens with golden yolks.',
                'price' => 26.00,
                'image' => '/images/products/free-range-organic-eggs.png',
                'stock' => 80,
                'unit' => 'pack',
                'is_featured' => false,
            ],

            // Bakery
            [
                'category_id' => $categories['bakery-pastry']->id,
                'name' => 'Artisan Sourdough Loaf',
                'slug' => 'artisan-sourdough-loaf',
                'description' => 'Naturally leavened sourdough bread baked in stone oven with crispy crust.',
                'price' => 20.00,
                'image' => '/images/products/artisan-sourdough-loaf.png',
                'stock' => 40,
                'unit' => 'pcs',
                'is_featured' => true,
            ],
            [
                'category_id' => $categories['bakery-pastry']->id,
                'name' => 'French Butter Croissants (2 pcs)',
                'slug' => 'french-butter-croissants',
                'description' => 'Flaky, buttery, multi-layered golden croissants prepared according to traditional recipe.',
                'price' => 25.00,
                'image' => '/images/products/french-butter-croissants.png',
                'stock' => 50,
                'unit' => 'pack',
                'is_featured' => false,
            ],

            // Beverages
            [
                'category_id' => $categories['beverages-juices']->id,
                'name' => 'Cold-Pressed Orange Juice',
                'slug' => 'cold-pressed-orange-juice',
                'description' => '100% raw squeezed juice without added sugar, water, or preservatives.',
                'price' => 32.00,
                'image' => '/images/products/cold-pressed-orange-juice.png',
                'stock' => 65,
                'unit' => 'liter',
                'is_featured' => true,
            ],
            [
                'category_id' => $categories['beverages-juices']->id,
                'name' => 'Premium Sparkling Spring Water',
                'slug' => 'premium-sparkling-spring-water',
                'description' => 'Natural alpine spring water lightly carbonated with fine gentle bubbles.',
                'price' => 12.00,
                'image' => '/images/products/premium-sparkling-spring-water.png',
                'stock' => 150,
                'unit' => 'pcs',
                'is_featured' => false,
            ],

            // Snacks & Nuts
            [
                'category_id' => $categories['snacks-nuts']->id,
                'name' => 'Roasted California Pistachios',
                'slug' => 'roasted-california-pistachios',
                'description' => 'Lightly sea-salted dry roasted premium pistachios in easy-open shells.',
                'price' => 68.00,
                'image' => '/images/products/roasted-california-pistachios.png',
                'stock' => 55,
                'unit' => 'pack',
                'is_featured' => true,
            ],
        ];

        $createdProducts = [];
        foreach ($productsData as $item) {
            $createdProducts[] = Product::create($item);
        }

        // 4. Sample Order for the customer
        $order = Order::create([
            'user_id' => $customer->id,
            'name' => 'Serdar Myradow',
            'phone' => '+993 65 123456',
            'delivery_address' => 'Aşgabat ş., Bitarap Türkmenistan şaýoly, jaý 42, öý 15',
            'notes' => 'Please ring the doorbell before arriving.',
            'status' => 'processing',
            'total_amount' => 110.50,
            'payment_method' => 'cash',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $createdProducts[0]->id, // Gala Apples
            'quantity' => 2,
            'price' => 18.50,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $createdProducts[4]->id, // Cherry Tomatoes
            'quantity' => 3,
            'price' => 24.50,
        ]);
    }
}
