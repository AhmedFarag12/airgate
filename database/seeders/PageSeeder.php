<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $aboutPage = Page::updateOrCreate(['id'=>1],[
            'ar' => [
                'title' => 'من نحن',
                'content' => 'من نحن',
            ],
            'en' => [
                'title' => 'About Us',
                'content' => 'About Us',
            ],
        ]);

        $privacyPage = Page::updateOrCreate(['id'=>2],[
            'ar' => [
                'title' => 'سياسة الخصوصية',
                'content' => 'سياسة الخصوصية',
            ],
            'en' => [
                'title' => 'Privacy Policy',
                'content' => 'Privacy Policy',
            ],
        ]);

        $termsPage = Page::updateOrCreate(['id'=>3],[
            'ar' => [
                'title' => 'شروط الاستخدام',
                'content' => 'شروط الاستخدام',
            ],
            'en' => [
                'title' => 'Terms Of Use',
                'content' => 'Terms Of Use',
            ],
        ]);
    }
}
