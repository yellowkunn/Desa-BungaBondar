<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AboutUs;

class TentangKamiSeeder extends Seeder
{
    public function run(): void
    {
        AboutUs::create([
            'title' => 'Desa Wisata Bunga Bondar',
            'background' => 'images/bg2.png',
            'content' => "Desa Bunga Bondar terletak di Kecamatan Sipirok, Kabupaten Tapanuli Selatan, dan dikenal dengan keindahan alam perbukitan serta iklim sejuk yang menenangkan. Pemandangan alam yang asri, udara segar, serta aliran sungai yang jernih menjadi daya tarik utama bagi wisatawan yang ingin menikmati suasana pedesaan. Potensi wisata alam yang ditawarkan meliputi trekking ringan, menikmati panorama hijau, hingga pengalaman menyatu dengan keseharian masyarakat lokal di lingkungan pedesaan tradisional.

Selain keindahan alam, Bunga Bondar juga kaya akan potensi wisata budaya. Desa ini merupakan salah satu desa tertua di Sipirok, dengan perkampungan tua yang berusia lebih dari 100 tahun. Salah satu ikon budaya yang masih lestari adalah Bagas Godang, rumah panggung khas Batak Angkola dengan tiang kayu besar, atap ijuk, dan dinding papan hitam sederhana. Bangunan seperti kantor lurah yang dirancang menyerupai Bagas Godang mencerminkan semangat pelestarian tradisi Dalihan Na Tolu, sebuah sistem kekerabatan yang menekankan harmoni sosial, gotong royong, dan nilai-nilai luhur masyarakat Angkola. Budaya ini terus hidup melalui upacara adat, seni tari, dan musik tradisional yang bisa diintegrasikan ke dalam program wisata untuk menjaga identitas lokal sekaligus menarik minat wisatawan budaya.

Warisan budaya Batak Angkola yang otentik menjadi ciri khas utama desa ini. Sejarah marga-marga yang melekat kuat dapat menjadi daya tarik bagi wisatawan yang tertarik menelusuri genealogi dan sejarah keluarga. Adat istiadat, seperti tradisi pernikahan, pertunjukan gondang, hingga tarian Tor-Tor khas Angkola, terus dilestarikan. Tak hanya itu, keberadaan makam tokoh adat atau situs bersejarah di desa ini juga memiliki nilai penting yang dapat dikembangkan sebagai destinasi wisata sejarah.

Potensi ekonomi kreatif Bunga Bondar juga tidak kalah menarik. Tenun ulos Angkola dengan teknik khas yang berbeda dari daerah lain menjadi produk unggulan yang bernilai tinggi. Proses pembuatannya bahkan dapat dijadikan atraksi wisata, di mana pengunjung dapat mengikuti workshop singkat untuk belajar langsung dari pengrajin. Kuliner khas Angkola, seperti ikan sale dan olahan rempah-rempah tradisional, juga bisa dikembangkan sebagai produk unggulan untuk wisata kuliner. Selain itu, kerajinan tangan berbahan alam lokal, seperti ukiran kayu dan anyaman, dapat dikemas sebagai suvenir khas desa.

Dengan kekayaan alam, budaya, dan potensi ekonomi kreatifnya, Desa Bunga Bondar menghadirkan perpaduan lengkap antara wisata alam, budaya, dan produk lokal yang autentik. Keaslian dan keunikan desa ini menjadikannya destinasi berkelanjutan yang dapat memberikan manfaat ekonomi bagi masyarakat sekaligus menjaga identitas budaya Angkola.",
            'visi' => 'Visi',
            'visiContent' => 'Menjadi desa wisata alam dan ekowisata berbasis masyarakat yang berkelanjutan dengan menjadikan Danau Marsabut sebagai ikon wisata unggulan.',
            'misi' => 'Misi',
            'misiContent' => json_encode([
                'Menjaga kelestarian lingkungan Danau Marsabut dan hutan sekitar.',
                'Mengembangkan paket wisata berbasis alam, trekking, dan ekowisata.',
                'Mendorong kreativitas warga dalam menciptakan produk lokal khas desa.',
                'Meningkatkan kesadaran wisata ramah lingkungan bagi masyarakat dan wisatawan.',
                'Memperluas jaringan promosi dan kerjasama dengan pelaku pariwisata.',
            ]),
            'gambar' => 'images/bungabondar.jpg'
        ]);
    }
}
