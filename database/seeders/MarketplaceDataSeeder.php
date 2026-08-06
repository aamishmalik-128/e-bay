<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Store;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\DeliveryTracking;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Str;

class MarketplaceDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles
        $sellerRole = Role::findOrCreate('Seller');
        $buyerRole = Role::findOrCreate('Buyer');
        $riderRole = Role::findOrCreate('Delivery Guy');

        // 2. Create Users
        $sellerUser1 = User::firstOrCreate(
            ['email' => 'techvault@ebay.com'],
            ['name' => 'Alex Rivera (TechVault Owner)', 'password' => bcrypt('password123'), 'status' => 'active', 'phone' => '+15550192831']
        );
        $sellerUser1->assignRole($sellerRole);

        $sellerUser2 = User::firstOrCreate(
            ['email' => 'urbanthread@ebay.com'],
            ['name' => 'Elena Rostova (UrbanThread Owner)', 'password' => bcrypt('password123'), 'status' => 'active', 'phone' => '+15550192832']
        );
        $sellerUser2->assignRole($sellerRole);

        $sellerUser3 = User::firstOrCreate(
            ['email' => 'autopro@ebay.com'],
            ['name' => 'Marcus Miller (AutoPro Owner)', 'password' => bcrypt('password123'), 'status' => 'active', 'phone' => '+15550192833']
        );
        $sellerUser3->assignRole($sellerRole);

        $sellerUser4 = User::firstOrCreate(
            ['email' => 'toykingdom@ebay.com'],
            ['name' => 'Sarah Jenkins (ToyKingdom Owner)', 'password' => bcrypt('password123'), 'status' => 'active', 'phone' => '+15550192834']
        );
        $sellerUser4->assignRole($sellerRole);

        // Riders
        $rider1 = User::firstOrCreate(
            ['email' => 'rider1@ebay.com'],
            ['name' => 'Jake Sullivan (Express Rider #1)', 'password' => bcrypt('password123'), 'status' => 'active', 'phone' => '+15550991122']
        );
        $rider1->assignRole($riderRole);

        $rider2 = User::firstOrCreate(
            ['email' => 'rider2@ebay.com'],
            ['name' => 'Carlos Mendez (Express Rider #2)', 'password' => bcrypt('password123'), 'status' => 'active', 'phone' => '+15550993344']
        );
        $rider2->assignRole($riderRole);

        // Buyers
        $buyer1 = User::firstOrCreate(
            ['email' => 'buyer1@ebay.com'],
            ['name' => 'Sophia Martinez', 'password' => bcrypt('password123'), 'status' => 'active', 'phone' => '+15550774411']
        );
        $buyer1->assignRole($buyerRole);

        $buyer2 = User::firstOrCreate(
            ['email' => 'buyer2@ebay.com'],
            ['name' => 'Ethan Walker', 'password' => bcrypt('password123'), 'status' => 'active', 'phone' => '+15550774422']
        );
        $buyer2->assignRole($buyerRole);

        // 3. Categories
        $catElectronics = Category::updateOrCreate(
            ['name' => 'Electronics'],
            ['slug' => 'electronics', 'commission_rate' => 8.00]
        );

        $catFashion = Category::updateOrCreate(
            ['name' => 'Fashion & Wear'],
            ['slug' => 'fashion', 'commission_rate' => 10.00]
        );

        $catKids = Category::updateOrCreate(
            ['name' => 'Kids & Toys'],
            ['slug' => 'kids', 'commission_rate' => 10.00]
        );

        $catMotors = Category::updateOrCreate(
            ['name' => 'Motors & Parts'],
            ['slug' => 'motors', 'commission_rate' => 7.50]
        );

        $catCollectibles = Category::updateOrCreate(
            ['name' => 'Collectibles & Art'],
            ['slug' => 'collectibles', 'commission_rate' => 12.00]
        );

        $catHome = Category::updateOrCreate(
            ['name' => 'Home & Garden'],
            ['slug' => 'home', 'commission_rate' => 9.00]
        );

        // 4. Stores
        $store1 = Store::updateOrCreate(
            ['user_id' => $sellerUser1->id],
            [
                'name' => 'TechVault Official Electronics',
                'slug' => 'techvault-electronics',
                'description' => 'Authorized premium consumer electronics, laptops, smartphones, and audio gear.',
                'status' => 'approved',
                'commission_rate' => 8.00,
            ]
        );

        $store2 = Store::updateOrCreate(
            ['user_id' => $sellerUser2->id],
            [
                'name' => 'UrbanThread Apparel & Kicks',
                'slug' => 'urbanthread-fashion',
                'description' => 'Streetwear, authentic sneakers, designer hoodies, and luxury apparel.',
                'status' => 'approved',
                'commission_rate' => 10.00,
            ]
        );

        $store3 = Store::updateOrCreate(
            ['user_id' => $sellerUser3->id],
            [
                'name' => 'AutoPro Performance Parts',
                'slug' => 'autopro-motors',
                'description' => 'High-performance automotive components, brake pads, fluids, and digital tools.',
                'status' => 'approved',
                'commission_rate' => 7.50,
            ]
        );

        $store4 = Store::updateOrCreate(
            ['user_id' => $sellerUser4->id],
            [
                'name' => 'ToyKingdom Interactive',
                'slug' => 'toykingdom-kids',
                'description' => 'Educational toys, LEGO Technic sets, remote control robots, and kids games.',
                'status' => 'approved',
                'commission_rate' => 10.00,
            ]
        );

        // 5. Products & Multiple High-Quality Gallery Image URLs per Product
        // Product 1: MacBook Pro
        $p1 = Product::updateOrCreate(
            ['slug' => 'apple-macbook-pro-16-m3-max'],
            [
                'store_id' => $store1->id,
                'category_id' => $catElectronics->id,
                'name' => 'Apple MacBook Pro 16" M3 Max (36GB RAM, Liquid Retina XDR)',
                'description' => 'The ultimate pro laptop featuring the groundbreaking M3 Max chip, 16.2-inch Liquid Retina XDR display, and up to 22 hours of battery life.',
                'base_price' => 2499.00,
                'stock' => 15,
                'sku' => 'MAC-M3-16',
                'images' => [
                    'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1611186871348-b1ce696e52c9?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1541807084-5c52b6b3adef?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1525547719571-a2d4ac8945e2?w=800&auto=format&fit=crop&q=80'
                ],
                'is_active' => true,
            ]
        );
        ProductVariant::updateOrCreate(['product_id' => $p1->id, 'name' => '1TB Superfast SSD'], ['sku' => 'MAC-M3-1TB', 'additional_price' => 0.00, 'stock' => 10]);
        ProductVariant::updateOrCreate(['product_id' => $p1->id, 'name' => '2TB Superfast SSD'], ['sku' => 'MAC-M3-2TB', 'additional_price' => 400.00, 'stock' => 5]);

        // Product 2: Sony Headphones
        $p2 = Product::updateOrCreate(
            ['slug' => 'sony-wh-1000xm5-wireless-headphones'],
            [
                'store_id' => $store1->id,
                'category_id' => $catElectronics->id,
                'name' => 'Sony WH-1000XM5 Wireless Noise Canceling Headphones',
                'description' => 'Industry-leading noise canceling with two processors and eight microphones. Exceptional sound quality and crystal-clear hands-free calling.',
                'base_price' => 349.00,
                'stock' => 40,
                'sku' => 'SNY-XM5-BLK',
                'images' => [
                    'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1484704849700-f032a568e944?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1546435770-a3e426bf472b?w=800&auto=format&fit=crop&q=80'
                ],
                'is_active' => true,
            ]
        );
        ProductVariant::updateOrCreate(['product_id' => $p2->id, 'name' => 'Midnight Black'], ['sku' => 'SNY-XM5-BLK-VAR', 'additional_price' => 0.00, 'stock' => 20]);
        ProductVariant::updateOrCreate(['product_id' => $p2->id, 'name' => 'Silver Edition'], ['sku' => 'SNY-XM5-SLV-VAR', 'additional_price' => 0.00, 'stock' => 20]);

        // Product 3: Galaxy S24 Ultra
        $p3 = Product::updateOrCreate(
            ['slug' => 'samsung-galaxy-s24-ultra-5g'],
            [
                'store_id' => $store1->id,
                'category_id' => $catElectronics->id,
                'name' => 'Samsung Galaxy S24 Ultra 5G (256GB Titanium)',
                'description' => 'Meet Galaxy S24 Ultra with Galaxy AI, 200MP camera with Optical Quality Zoom, and embedded S Pen.',
                'base_price' => 1199.00,
                'stock' => 25,
                'sku' => 'SAM-S24U-256',
                'images' => [
                    'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1565849904461-04a58ad377e0?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1598327105666-5b89351aff97?w=800&auto=format&fit=crop&q=80'
                ],
                'is_active' => true,
            ]
        );
        ProductVariant::updateOrCreate(['product_id' => $p3->id, 'name' => 'Titanium Gray'], ['sku' => 'SAM-S24U-GRY', 'additional_price' => 0.00, 'stock' => 15]);
        ProductVariant::updateOrCreate(['product_id' => $p3->id, 'name' => 'Titanium Violet'], ['sku' => 'SAM-S24U-VLT', 'additional_price' => 0.00, 'stock' => 10]);

        // Product 4: Air Jordan 1
        $p4 = Product::updateOrCreate(
            ['slug' => 'nike-air-jordan-1-retro-high-og'],
            [
                'store_id' => $store2->id,
                'category_id' => $catFashion->id,
                'name' => 'Nike Air Jordan 1 Retro High OG Sneaker',
                'description' => 'Iconic classic high-top sneaker crafted with premium leather, encapsulated Air cushioning, and original Chicago color blocking.',
                'base_price' => 180.00,
                'stock' => 20,
                'sku' => 'JDN-1-OG',
                'images' => [
                    'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1607522370275-f14206abe5d3?w=800&auto=format&fit=crop&q=80'
                ],
                'is_active' => true,
            ]
        );
        ProductVariant::updateOrCreate(['product_id' => $p4->id, 'name' => 'US Men 9.5'], ['sku' => 'JDN-1-95', 'additional_price' => 0.00, 'stock' => 10]);
        ProductVariant::updateOrCreate(['product_id' => $p4->id, 'name' => 'US Men 10.5'], ['sku' => 'JDN-1-105', 'additional_price' => 0.00, 'stock' => 10]);

        // Product 5: Heavyweight Hoodie
        $p5 = Product::updateOrCreate(
            ['slug' => 'designer-oversized-heavyweight-hoodie'],
            [
                'store_id' => $store2->id,
                'category_id' => $catFashion->id,
                'name' => 'UrbanThread Heavyweight 500GSM Fleece Hoodie',
                'description' => 'Ultra-thick 500GSM cotton fleece hoodie featuring drop shoulders, double-layered hood, and pre-shrunk vintage wash.',
                'base_price' => 85.00,
                'stock' => 50,
                'sku' => 'UT-HD-500',
                'images' => [
                    'https://images.unsplash.com/photo-1556905055-8f358a7a47b2?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1509967419530-da38b4704bc6?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1578587018452-892bacefd3f2?w=800&auto=format&fit=crop&q=80'
                ],
                'is_active' => true,
            ]
        );
        ProductVariant::updateOrCreate(['product_id' => $p5->id, 'name' => 'Vintage Black / L'], ['sku' => 'UT-HD-BLK-L', 'additional_price' => 0.00, 'stock' => 25]);
        ProductVariant::updateOrCreate(['product_id' => $p5->id, 'name' => 'Off White / XL'], ['sku' => 'UT-HD-WHT-XL', 'additional_price' => 0.00, 'stock' => 25]);

        // Product 6: Ceramic Brake Pads
        $p6 = Product::updateOrCreate(
            ['slug' => 'high-performance-ceramic-brake-pads-set'],
            [
                'store_id' => $store3->id,
                'category_id' => $catMotors->id,
                'name' => 'AutoPro Ceramic High-Performance Brake Pads Set',
                'description' => 'Low-dust, noise-free ceramic brake pad set designed for superior stopping power and heat resistance.',
                'base_price' => 125.00,
                'stock' => 60,
                'sku' => 'AP-BRK-CRM',
                'images' => [
                    'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1558981403-c5f9899a28bc?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=800&auto=format&fit=crop&q=80'
                ],
                'is_active' => true,
            ]
        );

        // Product 7: Motor Oil
        $p7 = Product::updateOrCreate(
            ['slug' => 'castrol-edge-full-synthetic-motor-oil-5w-30'],
            [
                'store_id' => $store3->id,
                'category_id' => $catMotors->id,
                'name' => 'Castrol EDGE Full Synthetic Motor Oil 5W-30 (5 Quarts)',
                'description' => 'Advanced full synthetic engine oil providing max performance under extreme pressure and temperature.',
                'base_price' => 38.99,
                'stock' => 100,
                'sku' => 'CST-OIL-5W30',
                'images' => [
                    'https://images.unsplash.com/photo-1619642751034-765dfdf7c58e?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1563720223185-11003d516935?w=800&auto=format&fit=crop&q=80'
                ],
                'is_active' => true,
            ]
        );

        // Product 8: LEGO Bugatti
        $p8 = Product::updateOrCreate(
            ['slug' => 'lego-technic-bugatti-bolide-building-set'],
            [
                'store_id' => $store4->id,
                'category_id' => $catKids->id,
                'name' => 'LEGO Technic Bugatti Bolide Racing Car Model Set',
                'description' => 'Authentic racing car building kit featuring working W16 engine, steering, and scissor doors.',
                'base_price' => 49.99,
                'stock' => 45,
                'sku' => 'LEGO-BUG-905',
                'images' => [
                    'https://images.unsplash.com/photo-1585366119957-e9730b6d0f60?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1560169897-fc0cdbdfa4d5?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1596461404969-9ae70f2830c1?w=800&auto=format&fit=crop&q=80'
                ],
                'is_active' => true,
            ]
        );

        // 6. Sample Orders & Pool Tasks
        $order1 = Order::updateOrCreate(
            ['order_number' => 'ORD-98412001'],
            [
                'buyer_id' => $buyer1->id,
                'store_id' => $store1->id,
                'rider_id' => null,
                'subtotal' => 349.00,
                'admin_commission' => 27.92,
                'seller_earnings' => 321.08,
                'delivery_fee' => 5.00,
                'grand_total' => 354.00,
                'order_status' => 'ready_for_pickup',
                'payment_status' => 'escrow_held',
                'shipping_address' => "Address: 1042 Market Street, Apt 5B, San Francisco, CA\nPhone: +15550774411",
            ]
        );
        OrderItem::updateOrCreate(
            ['order_id' => $order1->id, 'product_id' => $p2->id],
            [
                'product_name' => $p2->name,
                'variant_name' => 'Midnight Black',
                'unit_price' => 349.00,
                'quantity' => 1,
                'total_price' => 349.00,
            ]
        );

        // Order 2 (Assigned to Rider 1, On the way)
        $order2 = Order::updateOrCreate(
            ['order_number' => 'ORD-98412002'],
            [
                'buyer_id' => $buyer2->id,
                'store_id' => $store2->id,
                'rider_id' => $rider1->id,
                'subtotal' => 180.00,
                'admin_commission' => 18.00,
                'seller_earnings' => 162.00,
                'delivery_fee' => 5.00,
                'grand_total' => 185.00,
                'order_status' => 'on_the_way',
                'payment_status' => 'escrow_held',
                'shipping_address' => "Address: 550 Fifth Avenue, Suite 12, New York, NY\nPhone: +15550774422",
            ]
        );
        OrderItem::updateOrCreate(
            ['order_id' => $order2->id, 'product_id' => $p4->id],
            [
                'product_name' => $p4->name,
                'variant_name' => 'US Men 10.5',
                'unit_price' => 180.00,
                'quantity' => 1,
                'total_price' => 180.00,
            ]
        );
        DeliveryTracking::updateOrCreate(
            ['order_id' => $order2->id],
            [
                'rider_id' => $rider1->id,
                'latitude' => 37.7749,
                'longitude' => -122.4194,
            ]
        );

    }
}
