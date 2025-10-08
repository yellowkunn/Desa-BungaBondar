<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Dashboard;

class DashboardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hero Section
        Dashboard::create([
            'section' => 'hero',
            'title1' => 'DESA WISATA',
            'title2' => 'DESA BUNGA BONDAR',
            'background' => 'images/bg1.png',
        ]);

        // Tentang Desa Wisata
        Dashboard::create([
            'section' => 'tentang',
            'title1' => 'Desa Wisata',
            'title2' => 'Bunga Bondar',
            'konten' => 'Desa Bunga Bondar terletak di Kecamatan Sipirok, yang dikenal dengan keindahan alam perbukitan dan iklim sejuk. Potensi ini meliputi pemandangan alam yang indah, udara segar, serta aliran sungai yang dapat dimanfaatkan untuk wisata alam seperti trekking ringan atau menikmati panorama pedesaan yang asri. ',
            'background' => 'images/bungabondar2.jpg',
        ]);

        // Destinasi Wisata Section
        Dashboard::create([
            'section' => 'destinasi',
            'title1' => 'Destinasi Wisata Bunga Bondar',
            'konten' => 'Objek Wisata Desa Bunga Bondar adalah Aek Sijorni, Bukit Tor Simago-Mago, dan Air Terjun Silima-lima',
        ]);

        // Paket Wisata Section
        Dashboard::create([
            'section' => 'paket',
            'title1' => 'Paket Wisata Pilihan',
        ]);
    }
}
