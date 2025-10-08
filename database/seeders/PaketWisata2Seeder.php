<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PaketWisata2;
use App\Models\Itinerary;

class PaketWisata2Seeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ============================
        // PAKET WISATA 3D2N
        // ============================
        $paket3d2n = PaketWisata2::create(['label' => '3D2N']);

        $itineraries3d2n = [
            ['Hari 1', '04.00 – 04.30', 'Berkumpul di Lapangan Merdeka Medan, registrasi peserta, briefing singkat perjalanan'],
            ['Hari 1', '04.30 – 08.00', 'Perjalanan menuju Parapat'],
            ['Hari 1', '08.00 – 08.30', 'Sarapan ringan di Parapat dengan pemandangan Danau Toba'],
            ['Hari 1', '08.30 – 15.00', 'Perjalanan menuju Sipirok, singgah untuk makan siang'],
            ['Hari 1', '15.00 – 17.00', 'Explore Sipirok – menjelajahi alam, kota sejuk di kaki pegunungan, kopi khas, kuliner tradisional, keramahan warga'],
            ['Hari 1', '17.00 – 17.30', 'Perjalanan menuju hotel'],
            ['Hari 1', '17.30 – Malam', 'Check-in hotel, makan malam, free program'],
            ['Hari 2', '07.00 – 08.30', 'Perjalanan menuju Desa Sidap Dap'],
            ['Hari 2', '08.30 – 10.00', 'Desa Sidap Dap – melihat rumah adat, belajar alat musik tradisional, mencicipi kopi, interaksi dengan masyarakat, menikmati panorama kebun & sawah'],
            ['Hari 2', '10.00 – 11.20', 'Perjalanan menuju Air Terjun Silima Lima'],
            ['Hari 2', '11.20 – 12.00', 'Air Terjun Silima Lima – air jernih lima tingkatan, udara sejuk pegunungan'],
            ['Hari 2', '12.00 – 13.00', 'Makan siang di restoran lokal'],
            ['Hari 2', '13.00 – 14.30', 'Perjalanan menuju Aek Sijorni'],
            ['Hari 2', '14.30 – 15.00', 'Aek Sijorni – air terjun berundak, air jernih kehijauan dikelilingi pepohonan'],
            ['Hari 2', '15.00 – 16.00', 'Perjalanan menuju Kebun Bunga Matahari Batang Bahal'],
            ['Hari 2', '16.00 – 17.00', 'Kebun Bunga Matahari Batang Bahal – hamparan bunga matahari luas, spot foto favorit'],
            ['Hari 2', '17.00 – 17.30', 'Perjalanan menuju hotel Padang Sidempuan'],
            ['Hari 2', '17.30 – Malam', 'Check-in hotel, makan malam, free program'],
            ['Hari 3', '06.00 – 07.00', 'Sarapan pagi, check-out, briefing'],
            ['Hari 3', '07.00 – 08.00', 'Explore Padang Sidempuan / Kota Salak, beli souvenir'],
            ['Hari 3', '08.00 – 16.00', 'Perjalanan menuju Brastagi, singgah di Pasar Buah Brastagi untuk makan siang & beli souvenir'],
            ['Hari 3', '16.00 – 19.00', 'Perjalanan menuju Medan'],
            ['Hari 3', '19.00', 'Perjalanan selesai'],
        ];

        foreach ($itineraries3d2n as $data) {
            Itinerary::create([
                'paket_wisata2_id' => $paket3d2n->id,
                'hari' => $data[0],
                'waktu' => $data[1],
                'deskripsi' => $data[2],
            ]);
        }

        // ============================
        // PAKET WISATA 2D1N
        // ============================
        $paket2d1n = PaketWisata2::create(['label' => '2D1N']);

        $itineraries2d1n = [
            ['Hari 1', '04.00 – 04.30', 'Berkumpul di Lapangan Merdeka Medan, registrasi peserta, briefing singkat perjalanan'],
            ['Hari 1', '04.30 – 08.00', 'Perjalanan menuju Parapat'],
            ['Hari 1', '08.00 – 08.30', 'Sarapan ringan di Parapat dengan pemandangan Danau Toba'],
            ['Hari 1', '08.30 – 15.00', 'Perjalanan menuju Sipirok, singgah untuk makan siang'],
            ['Hari 1', '15.00 – 17.00', 'Explore Sipirok – menjelajahi alam, kota sejuk di kaki pegunungan, kopi khas, kuliner tradisional, keramahan warga'],
            ['Hari 1', '17.00 – 17.30', 'Perjalanan menuju hotel'],
            ['Hari 1', '17.30 – Malam', 'Check-in hotel, makan malam, free program'],
            ['Hari 2', '06.00 – 07.00', 'Sarapan pagi, check-out, briefing'],
            ['Hari 2', '07.00 – 08.30', 'Perjalanan menuju Desa Sidap Dap'],
            ['Hari 2', '08.30 – 10.00', 'Desa Sidap Dap – melihat rumah adat, belajar alat musik tradisional, mencicipi kopi, interaksi dengan masyarakat, menikmati panorama kebun & sawah'],
            ['Hari 2', '10.00 – 11.20', 'Perjalanan menuju Kota Salak, Padang Sidempuan'],
            ['Hari 2', '11.20 – 12.00', 'Explore Padang Sidempuan/Kota Salak, membeli souvenir'],
            ['Hari 2', '12.00 – 22.00', 'Perjalanan menuju Medan via Brastagi, singgah untuk makan malam'],
            ['Hari 2', '22.00', 'Perjalanan selesai'],
        ];

        foreach ($itineraries2d1n as $data) {
            Itinerary::create([
                'paket_wisata2_id' => $paket2d1n->id,
                'hari' => $data[0],
                'waktu' => $data[1],
                'deskripsi' => $data[2],
            ]);
        }

        // ============================
        // PAKET WISATA 1D
        // ============================
        $paket1d = PaketWisata2::create(['label' => '1D']);

        $itineraries1d = [
            ['Hari 1', '06.00 – 07.00', 'Berkumpul di Sipirok, registrasi peserta, briefing singkat perjalanan'],
            ['Hari 1', '07.00 – 08.30', 'Perjalanan menuju Desa Sidap Dap'],
            ['Hari 1', '08.30 – 10.00', 'Desa Sidap Dap – mengunjungi desa wisata, melihat rumah adat, belajar alat musik tradisional, mencicipi kopi asli Sipirok, berinteraksi dengan masyarakat, menikmati panorama kebun & sawah'],
            ['Hari 1', '10.00 – 11.20', 'Perjalanan menuju Air Terjun Silima Lima'],
            ['Hari 1', '11.20 – 12.00', 'Air Terjun Silima Lima – air jernih lima tingkatan, udara sejuk pegunungan'],
            ['Hari 1', '12.00 – 13.00', 'Makan siang di restoran lokal'],
            ['Hari 1', '13.00 – 14.30', 'Perjalanan menuju Aek Sijorni'],
            ['Hari 1', '14.30 – 15.00', 'Aek Sijorni – air terjun berundak, aliran jernih kehijauan, dikelilingi pepohonan rimbun, ikon wisata alam Tapanuli Selatan'],
            ['Hari 1', '15.00 – 16.00', 'Perjalanan menuju Kebun Bunga Matahari Batang Bahal'],
            ['Hari 1', '16.00 – 17.00', 'Kebun Bunga Matahari Batang Bahal – hamparan bunga matahari luas, spot foto favorit dengan latar kuning cerah'],
            ['Hari 1', '17.00 – 17.30', 'Perjalanan menuju tempat pertemuan / titik akhir, perjalanan selesai'],
        ];

        foreach ($itineraries1d as $data) {
            Itinerary::create([
                'paket_wisata2_id' => $paket1d->id,
                'hari' => $data[0],
                'waktu' => $data[1],
                'deskripsi' => $data[2],
            ]);
        }
    }
}
