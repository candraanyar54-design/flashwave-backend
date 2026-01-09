<?php

namespace Database\Seeders;

use App\Models\About;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
class AboutSeeder extends Seeder
{
public function run()
{
    About::create([
        'title' => 'Tentang FlashWave',
        'description' => 'FlashWave adalah toko online terpercaya.',
        'vision' => 'Menjadi e-commerce terbaik',
        'mission' => 'Pelayanan cepat dan aman',
        'email' => 'support@flashwave.com',
        'phone' => '08123456789'
    ]);
}

}