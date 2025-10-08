<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DestinasiWisata;

class DestinasiWisataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DestinasiWisata::create([
            'title' => 'Destinasi Wisata',
            'background' => 'images/bg2.png',
        ]);
        $data = [
            [
                'title' => 'Destinasi Wisata',
                'background' => 'images/bg2.png',
                'cardTitle' => 'Aek Sijorni',
                'gambar' => 'images/destinasi/destinasi1.jpg',
                'cardContent' => "Dikenal sebagai ikon pariwisata Tapanuli Selatan, Aek Sijorni (air jernih) adalah air terjun bertingkat yang mengalir di atas bebatuan kapur, menciptakan pemandangan seperti tangga raksasa. Keunikan ini dikelilingi oleh rimbunnya pohon kelapa, memberikan suasana sejuk dan alami, sangat cocok untuk liburan keluarga."
            ],
            [
                'title' => 'Destinasi Wisata',
                'background' => 'images/bg2.png',
                'cardTitle' => 'Bukit Tor Simago-Mago',
                'gambar' => 'images/destinasi/destinasi2.jpg',
                'cardContent' => "Dijuluki sebagai 'Balkon Pemandangan Sipirok', destinasi ini merupakan puncak bukit yang menawarkan panorama hamparan perbukitan hijau, lembah, dan persawahan yang luas. Tempat ini sangat ideal untuk menikmati udara sejuk, bersantai, dan berfoto (selfie) dengan latar belakang pemandangan yang indah."
            ],
            [
                'title' => 'Destinasi Wisata',
                'background' => 'images/bg2.png',
                'cardTitle' => 'Air Terjun Silima-lima',
                'gambar' => 'images/destinasi/destinasi3.jpg',
                'cardContent' => "Salah satu objek wisata air terjun yang megah dengan ketinggian sekitar 40-80 meter dan berada di ketinggian sekitar 1.000 mdpl. Untuk mencapainya, wisatawan harus menuruni ratusan anak tangga, namun perjuangan akan terbayar lunas dengan pemandangan kaskade air terjun yang jatuh deras diapit bebatuan alam."
            ],
        ];

        foreach ($data as $item) {
            DestinasiWisata::create($item);
        }
    }
}
