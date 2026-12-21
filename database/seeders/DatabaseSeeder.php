<?php

namespace Database\Seeders;

use App\Models\Setting;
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
        // 1. Admin & Customer Users
        User::updateOrCreate(
            ['email' => 'admin@aurixc.com'],
            [
                'name' => 'Aurixc Store Admin',
                'role' => 'admin',
                'phone' => '+880 1700-000000',
                'address' => 'House 24, Road 11, Banani',
                'city' => 'Dhaka',
                'password' => Hash::make('Password123!'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'customer@aurixc.com'],
            [
                'name' => 'Ariyan Chowdhury',
                'role' => 'customer',
                'phone' => '01823456789',
                'address' => 'Road 7, Dhanmondi',
                'city' => 'Dhaka',
                'password' => Hash::make('Password123!'),
            ]
        );

        // 2. Store Configuration Settings
        $settings = [
            'store_name' => 'Aurixc',
            'store_tagline' => 'Modern Fashion, Electronics, Crockeries & Cosmetics',
            'store_email' => 'support@aurixc.com',
            'store_phone' => '+880 1700-000000',
            'store_address' => 'House 24, Road 11, Banani, Dhaka 1213, Bangladesh',
            'trade_license_no' => 'TRAD/DNCC/048291/2026',
            'managing_director_name' => 'Aurixc Commerce Ltd.',
            'delivery_time_inside_dhaka' => '1 to 2 days',
            'delivery_time_outside_dhaka' => '2 to 4 days',
            'refund_timeline' => '7 days hassle-free return & exchange',
            'currency_symbol' => '৳',
            'currency_code' => 'BDT',
            'shipping_cost_standard' => '60',
            'shipping_cost_outside' => '120',
            'free_shipping_threshold' => '3000',

            // shurjoPay Gateway Settings
            'shurjopay_environment' => env('SHURJOPAY_ENVIRONMENT', 'sandbox'),
            'shurjopay_server_url' => env('SHURJOPAY_SERVER_URL', 'https://sandbox.shurjopayment.com/api'),
            'shurjopay_username' => env('SHURJOPAY_USERNAME', 'sp_sandbox'),
            'shurjopay_password' => env('SHURJOPAY_PASSWORD', 'pyyk97hu&6u6'),
            'shurjopay_prefix' => env('SHURJOPAY_PREFIX', 'AUX'),
            'shurjopay_store_id' => env('SHURJOPAY_STORE_ID', '1'),
        ];

        foreach ($settings as $key => $val) {
            Setting::set($key, $val, str_starts_with($key, 'shurjopay') ? 'shurjopay' : 'general');
        }

        // 3. Seed Aurixc 4-Category Catalog (Fashion, Electronics, Crockeries, Cosmetics)
        $this->call(AurixcCatalogSeeder::class);
    }
}
