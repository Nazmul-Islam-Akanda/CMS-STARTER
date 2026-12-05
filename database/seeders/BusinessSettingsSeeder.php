<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BusinessSettingsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('business_settings')->updateOrInsert(
            ['id' => 1],
            [
                'business_name' => 'JUAAB',
                'business_email' => 'jlpt-support@juaab-bd.org',
                'business_phone' => '+8801712345678',
                'website_url' => 'https://juaab-portfolio.kerpbd.com/',
                'address' => '28 Indira Road, Farmgate, Dhaka 1215',
                'logo' => '/images/default.svg',
                'favicon_icon' => '/images/default.svg',
                'facebook_url' => 'https://www.facebook.com/people/JUAAB/100067048953107/',
                'youtube_url' => 'https://www.youtube.com/',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        );
    }
}
