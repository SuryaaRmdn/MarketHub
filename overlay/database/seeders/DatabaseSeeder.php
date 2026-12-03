<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Admin', 'email' => 'admin@markethub.test', 'password' => 'password', 'role' => 'admin']);
        User::create(['name' => 'Budi Pembeli', 'email' => 'buyer@markethub.test', 'password' => 'password']);

        $cats = collect(['Elektronik', 'Fashion', 'Rumah Tangga', 'Hobi'])->map(fn ($n) => Category::create(['name' => $n]));

        $shops = [
            'seller@markethub.test'  => ['Toko Gadget Jaya', 'Penjual', [['Headset Bluetooth', 250000, 0], ['Power Bank 10000mAh', 180000, 0]]],
            'seller2@markethub.test' => ['Kaos Nusantara', 'Sari', [['Kaos Polos Premium', 85000, 1], ['Topi Baseball', 60000, 1]]],
        ];

        foreach ($shops as $email => [$shop, $name, $products]) {
            $user  = User::create(['name' => $name, 'email' => $email, 'password' => 'password', 'role' => 'seller']);
            $store = Store::create(['user_id' => $user->id, 'name' => $shop, 'slug' => Str::slug($shop),
                'description' => 'Penjual terpercaya di MarketHub.', 'status' => 'approved']);

            foreach ($products as [$pn, $price, $cat]) {
                Product::create(['store_id' => $store->id, 'category_id' => $cats[$cat]->id, 'name' => $pn,
                    'slug' => Str::slug($pn) . '-' . Str::lower(Str::random(5)), 'price' => $price, 'stock' => 20,
                    'description' => "$pn kualitas baik, siap kirim.", 'status' => 'active', 'featured' => true]);
            }
        }
    }
}
