<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Default Admin Account for SotejKhaddo Business Owner
        User::updateOrCreate(
            ['email' => 'admin@sotejkhaddo.com'],
            [
                'name' => 'SotejKhaddo Admin',
                'password' => Hash::make('password'),
            ]
        );

        $products = [
            [
                'slug' => 'jhola-combo',
                'title' => 'ঝোলা গুড় কম্বো',
                'subtitle' => 'LIQUID DATE JAGGERY COMBO',
                'price' => 1090,
                'original_price' => null,
                'weight' => '৩ কেজি',
                'category' => 'jaggery',
                'image' => '/images/jaggery-combo.jpg',
                'description' => 'পরিবারের সবার জন্য ৩ কেজির সাশ্রয়ী ঝোলা গুড় ও পাটালি কম্বো। রাজশাহীর বাগান থেকে সংগৃহীত শতভাগ খাঁটি রস থেকে তৈরি, কোনো চিনি বা প্রিজারভেটিভ নেই।',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'jaggery-25-combo',
                'title' => 'গুড়ের ২.৫ কেজি কম্বো',
                'subtitle' => '2.5 KG JAGGERY COMBO',
                'price' => 990,
                'original_price' => null,
                'weight' => '২.৫ কেজি',
                'category' => 'jaggery',
                'image' => '/images/jaggery-combo.jpg',
                'description' => '৫ রকমের ৫০০ গ্রাম করে গুড়ের দারুণ কম্বো প্যাকেজ—ফয়েল পাটালি, গোল পাটালি, ঝোলা গুড়, বীজ গুড় এবং দানাদার গুড় একসাথে।',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'foil-patali',
                'title' => 'ফয়েল পাটালি',
                'subtitle' => 'FOIL-WRAPPED PATALI JAGGERY',
                'price' => 410,
                'original_price' => 650,
                'weight' => '১ কেজি',
                'category' => 'jaggery',
                'image' => '/images/jaggery-foil-patali.jpg',
                'description' => 'স্বাস্থ্যসম্মত ফয়েল ট্রেতে সংরক্ষিত নরম-মুচমুচে খেজুরের পাটালি গুড়। দীর্ঘদিন সতেজ ও সুগন্ধি থাকে।',
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'slug' => 'gol-patali',
                'title' => 'গোল পাটালি',
                'subtitle' => 'ROUND PATALI JAGGERY',
                'price' => 400,
                'original_price' => 650,
                'weight' => '১ কেজি',
                'category' => 'jaggery',
                'image' => '/images/jaggery-round-patali.jpg',
                'description' => 'ঐতিহ্যবাহী মাটির ছাঁচে তৈরি খাঁটি গোল পাটালি। দুধ চিতই, পায়েস কিংবা শুধু খাওয়ার জন্য অতুলনীয়।',
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'slug' => 'chocolate-beej-gur',
                'title' => 'চকলেট বীজ গুড়',
                'subtitle' => 'CHOCOLATE SEED JAGGERY',
                'price' => 500,
                'original_price' => 750,
                'weight' => '১ কেজি',
                'category' => 'jaggery',
                'image' => '/images/jaggery-seed.jpg',
                'description' => 'দানা দানা ও চকলেটের মতো ঘন রঙের বিশেষ বীজ গুড়। সকালের নাশতায় রুটি বা মুড়ির সাথে দারুণ জমে।',
                'is_featured' => true,
                'sort_order' => 5,
            ],
            [
                'slug' => 'danadar-gur',
                'title' => 'দানাদার গুড়',
                'subtitle' => 'GRANULATED JAGGERY',
                'price' => 410,
                'original_price' => null,
                'weight' => '১ কেজি',
                'category' => 'jaggery',
                'image' => '/images/jaggery-seed.jpg',
                'description' => 'হাতে ঝরানো সোনালী দানাদার গুড়। চা, কফি, দই কিংবা যেকোনো মিষ্টি পদে চিনির প্রাকৃতিক বিকল্প।',
                'is_featured' => false,
                'sort_order' => 6,
            ],
            [
                'slug' => 'jhola-gur',
                'title' => 'ঝোলা গুড়',
                'subtitle' => 'LIQUID DATE JAGGERY',
                'price' => 400,
                'original_price' => null,
                'weight' => '১ কেজি',
                'category' => 'jaggery',
                'image' => '/images/jaggery-liquid.jpg',
                'description' => 'ফুড-গ্রেড কাঁচের বয়ামে প্যাক করা সতেজ তরল ঝোলা গুড়। পিঠা ভেজানো কিংবা ভাপা পিঠার জন্য সেরা।',
                'is_featured' => true,
                'sort_order' => 7,
            ],
            [
                'slug' => 'lomba-patali-gur',
                'title' => 'লম্বা পাটালি গুড়',
                'subtitle' => 'LONG PATALI JAGGERY',
                'price' => 400,
                'original_price' => null,
                'weight' => '১ কেজি',
                'category' => 'jaggery',
                'image' => '/images/jaggery-patali.jpg',
                'description' => 'গাঢ় লালচে-বাদামী রঙের খাঁটি লম্বা পাটালি গুড়। ভাঙলেই মিষ্টি ঘ্রাণ ছড়িয়ে পড়ে।',
                'is_featured' => false,
                'sort_order' => 8,
            ],
            [
                'slug' => 'kumro-bori',
                'title' => 'হোমমেড কুমড়ো বড়ি',
                'subtitle' => 'HOMEMADE PUMPKIN BORI',
                'price' => 700,
                'original_price' => null,
                'weight' => '১ কেজি',
                'category' => 'homemade',
                'image' => '/images/pumpkin-bori.jpg',
                'description' => 'ঘরে তৈরি চালকুমড়া ও মাসকলাই ডালের রোদে শুকানো কুমড়ো বড়ি। লাউ, শাক কিংবা মাছের ঝোলে বাঙালির রান্নাঘরের পুরোনো এক স্বাদ।',
                'is_featured' => true,
                'sort_order' => 9,
            ],
            [
                'slug' => 'amsotto-achar',
                'title' => 'আমসত্ত্ব আচার',
                'subtitle' => 'MANGO LEATHER PICKLE',
                'price' => 700,
                'original_price' => 800,
                'weight' => '১ কেজি',
                'category' => 'homemade',
                'image' => '/images/mango-pickle.jpg',
                'description' => 'খাঁটি আমসত্ত্ব দিয়ে তৈরি সুস্বাদু আচার, যেখানে মিষ্টি, টক ও ঝালের রয়েছে দারুণ সমন্বয়। বাছাই করা মসলা ও ঐতিহ্যবাহী স্বাদে তৈরি।',
                'is_featured' => true,
                'sort_order' => 10,
            ],
        ];

        foreach ($products as $p) {
            Product::updateOrCreate(['slug' => $p['slug']], $p);
        }

        // Seed 2 realistic BD demo orders if empty
        if (Order::count() === 0) {
            $gol = Product::where('slug', 'gol-patali')->first();
            $achar = Product::where('slug', 'amsotto-achar')->first();

            if ($gol) {
                $o1 = Order::create([
                    'order_number' => 'SK-100101',
                    'customer_name' => 'তানভীর আহমেদ',
                    'phone' => '01711223344',
                    'address' => 'বাড়ি ১২, রোড ৫, ধানমন্ডি',
                    'district' => 'ঢাকা',
                    'thana' => 'ধানমন্ডি',
                    'subtotal' => 400,
                    'delivery_charge' => 60,
                    'total' => 460,
                    'payment_method' => 'cod',
                    'status' => 'pending',
                ]);
                $o1->items()->create([
                    'product_id' => $gol->id,
                    'product_title' => $gol->title,
                    'product_weight' => $gol->weight,
                    'product_image' => $gol->image,
                    'unit_price' => $gol->price,
                    'quantity' => 1,
                    'line_total' => $gol->price,
                ]);
            }

            if ($achar && $gol) {
                $o2 = Order::create([
                    'order_number' => 'SK-100102',
                    'customer_name' => 'নুসরাত জাহান',
                    'phone' => '01819556677',
                    'address' => 'সাহেব বাজার জিরো পয়েন্ট',
                    'district' => 'রাজশাহী',
                    'thana' => 'বোয়ালিয়া',
                    'subtotal' => 1100,
                    'delivery_charge' => 100,
                    'total' => 1200,
                    'payment_method' => 'cod',
                    'status' => 'confirmed',
                ]);
                $o2->items()->createMany([
                    [
                        'product_id' => $achar->id,
                        'product_title' => $achar->title,
                        'product_weight' => $achar->weight,
                        'product_image' => $achar->image,
                        'unit_price' => $achar->price,
                        'quantity' => 1,
                        'line_total' => $achar->price,
                    ],
                    [
                        'product_id' => $gol->id,
                        'product_title' => $gol->title,
                        'product_weight' => $gol->weight,
                        'product_image' => $gol->image,
                        'unit_price' => $gol->price,
                        'quantity' => 1,
                        'line_total' => $gol->price,
                    ],
                ]);
            }
        }
    }
}
