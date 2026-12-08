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
            ['email' => 'admin@utsavbyshyamoraa.com'],
            [
                'name'      => 'UTSAV by Shyamoraa',
                'password'  => Hash::make('Admin@12345'),
                'role'      => 'super_admin',
                'is_active' => true,
            ]
        );

        // Categories & Subcategories
        $categories = [
            ['name' => 'Necklaces',           'icon' => '', 'is_featured' => true],
            ['name' => 'Earrings',            'icon' => '', 'is_featured' => true],
            ['name' => 'Rings',               'icon' => '', 'is_featured' => true],
            ['name' => 'Bracelets & Bangles', 'icon' => '', 'is_featured' => true],
            ['name' => 'Pendant Sets',        'icon' => '', 'is_featured' => true],
            ['name' => 'Bridal & Festive',    'icon' => '', 'is_featured' => true],
        ];

        foreach ($categories as $cat) {
            $created = Category::updateOrCreate(
                ['slug' => Str::slug($cat['name'])],
                array_merge($cat, ['slug' => Str::slug($cat['name']), 'is_active' => true])
            );

            $subs = match ($cat['name']) {
                'Necklaces' => [
                    'Choker Necklaces',
                    'Layered Necklaces',
                    'Statement Necklaces',
                    'Kundan Necklaces',
                    'Pearl Necklaces',
                ],
                'Earrings' => [
                    'Stud Earrings',
                    'Jhumkas',
                    'Chandbalis',
                    'Drop Earrings',
                    'Hoops',
                ],
                'Rings' => [
                    'Cocktail Rings',
                    'Solitaire Rings',
                    'Adjustable Rings',
                    'Band Rings',
                ],
                'Bracelets & Bangles' => [
                    'Tennis Bracelets',
                    'Cuff Bracelets',
                    'Charm Bracelets',
                    'Kadas & Bangles',
                ],
                'Pendant Sets' => [
                    'Daily Wear Pendant Sets',
                    'Festive Pendant Sets',
                    'Minimalist Pendants',
                ],
                'Bridal & Festive' => [
                    'Bridal Sets',
                    'Maang Tikka',
                    'Haath Phool',
                    'Payal & Anklets',
                ],
                default => [],
            };

            foreach ($subs as $sub) {
                Subcategory::updateOrCreate(
                    ['slug' => Str::slug($sub)],
                    [
                        'name'        => $sub,
                        'slug'        => Str::slug($sub),
                        'category_id' => $created->id,
                        'is_active'   => true,
                    ]
                );
            }
        }

        // Settings
        $settings = [
            ['key' => 'site_name',               'value' => 'UTSAV by Shyamoraa',                                                                                  'group' => 'general'],
            ['key' => 'site_tagline',            'value' => 'Crafting Timeless Elegance for Every Occasion',                                                       'group' => 'general'],
            ['key' => 'site_email',              'value' => 'support@utsavbyshyamoraa.com',                                                                        'group' => 'general'],
            ['key' => 'site_phone',              'value' => '+91 98765 43210',                                                                                     'group' => 'general'],
            ['key' => 'currency_symbol',         'value' => '₹',                                                                                                   'group' => 'general'],
            ['key' => 'currency_code',           'value' => 'INR',                                                                                                 'group' => 'general'],
            ['key' => 'free_shipping_threshold', 'value' => '500',                                                                                                 'group' => 'general'],
            ['key' => 'shipping_charge',         'value' => '60',                                                                                                  'group' => 'general'],
            ['key' => 'meta_description',        'value' => 'UTSAV by Shyamoraa — Shop premium necklaces, earrings, rings, bracelets, pendant sets, and bridal jewelry online.', 'group' => 'seo'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(['key' => $setting['key']], $setting);
        }

        $this->command->info('Seeded: UTSAV by Shyamoraa Admin, Categories, Subcategories, Settings');
        $this->command->info('Admin login: admin@utsavbyshyamoraa.com / Admin@12345');
    }
}
