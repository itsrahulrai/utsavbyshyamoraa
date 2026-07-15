<?php
namespace Database\Seeders;
use App\Models\Admin;
use App\Models\Category;
use App\Models\Setting;
use App\Models\Subcategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        Admin::updateOrCreate(
            ['email' => 'admin@gastroliv.com'],
            [
                'name'      => 'Gastroliv  Syrup',
                'password'  => Hash::make('Admin@12345'),
                'role'      => 'super_admin',
                'is_active' => true,
            ]
        );

        // Categories
            $categories = [
            ['name' => 'Piles Treatment', 'icon' => '', 'is_featured' => true],
            ['name' => 'Fistula Treatment', 'icon' => '', 'is_featured' => true],
            ['name' => 'Fissure Treatment', 'icon' => '', 'is_featured' => true],
            ['name' => 'Pilonidal Sinus Treatment', 'icon' => '', 'is_featured' => true],
            ['name' => 'Ksharsutra Treatment', 'icon' => '', 'is_featured' => true],
            ['name' => 'Ayurvedic Medicines', 'icon' => '', 'is_featured' => true],
            ['name' => 'Digestive Health', 'icon' => '', 'is_featured' => true],
            ['name' => 'Constipation Care', 'icon' => '', 'is_featured' => true],
            ['name' => 'Post Surgery Care', 'icon' => '', 'is_featured' => true],
        ];
        foreach ($categories as $cat) {
            $created = Category::updateOrCreate(
                ['slug' => Str::slug($cat['name'])],
                array_merge($cat, ['slug' => Str::slug($cat['name']), 'is_active' => true])
            );
            // Add sample subcategories
            $subs = match($cat['name']) {

                        'Piles Treatment' => [
                            'Internal Piles',
                            'External Piles',
                            'Bleeding Piles',
                            'Grade 1 Piles',
                            'Grade 2 Piles',
                            'Grade 3 Piles'
                        ],

                        'Fistula Treatment' => [
                            'Anal Fistula',
                            'Complex Fistula',
                            'Recurrent Fistula',
                            'Laser Fistula Treatment'
                        ],

                        'Fissure Treatment' => [
                            'Acute Fissure',
                            'Chronic Fissure',
                            'Laser Fissure Treatment'
                        ],

                        'Pilonidal Sinus Treatment' => [
                            'Pilonidal Cyst',
                            'Laser Pilonidal Sinus Treatment'
                        ],

                        'Ksharsutra Treatment' => [
                            'Fistula Ksharsutra',
                            'Piles Ksharsutra',
                            'Fissure Ksharsutra'
                        ],

                        'Ayurvedic Medicines' => [
                            'Piles Medicine',
                            'Fistula Medicine',
                            'Fissure Medicine',
                            'Digestive Syrup',
                            'Herbal Capsules',
                            'Pain Relief Oil'
                        ],

                        'Digestive Health' => [
                            'Acidity Care',
                            'Gas Relief',
                            'Gut Health Supplements'
                        ],

                        'Constipation Care' => [
                            'Herbal Laxatives',
                            'Fiber Supplements',
                            'Isabgol Products'
                        ],

                        'Post Surgery Care' => [
                            'Healing Cream',
                            'Pain Relief Medicine',
                            'Wound Care Products'
                        ],

                        default => [],
                    };
            foreach ($subs as $sub) {
                Subcategory::updateOrCreate(
                    ['slug' => Str::slug($sub)],
                    ['name' => $sub, 'slug' => Str::slug($sub), 'category_id' => $created->id, 'is_active' => true]
                );
            }
        }

        // Settings
        $settings = [
            ['key' => 'site_name',               'value' => 'Gastroliv  Syrup',        'group' => 'general'],
            ['key' => 'site_tagline',             'value' => 'Premium Quality Products',       'group' => 'general'],
            ['key' => 'site_email',               'value' => 'admin@gastroliv.com',   'group' => 'general'],
            ['key' => 'site_phone',               'value' => '+91 98765 43210',                'group' => 'general'],
            ['key' => 'currency_symbol',          'value' => '₹',                              'group' => 'general'],
            ['key' => 'currency_code',            'value' => 'INR',                            'group' => 'general'],
            ['key' => 'free_shipping_threshold',  'value' => '500',                            'group' => 'general'],
            ['key' => 'shipping_charge',          'value' => '60',                             'group' => 'general'],
            ['key' => 'meta_description',         'value' => 'Gastroliv  Syrup — Shop premium quality products online.', 'group' => 'seo'],
        ];
        foreach ($settings as $setting) {
            Setting::updateOrCreate(['key' => $setting['key']], $setting);
        }

        $this->command->info('Seeded: Admin, Categories, Subcategories, Settings');
        $this->command->info('Admin login: admin@gastroliv.com / Admin@12345');
    }
}
