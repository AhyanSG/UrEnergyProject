<?php

namespace Database\Seeders;

use App\Models\Lowongan;
use Illuminate\Database\Seeder;

class LowonganSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'id' => 1,
                'judul' => 'Insinyur Produksi Migas',
                'divisi' => 'Hulu',
                'lokasi' => 'Balikpapan, Kalimantan Timur',
                'deskripsi' => 'Memantau dan mengoptimalkan produksi minyak dan gas di lapangan.',
                'persyaratan' => [
                    'Minimal S1 Teknik Perminyakan, Kimia, atau Mesin',
                    'IPK minimal 3.00',
                    'Pengalaman di industri migas menjadi nilai plus',
                    'Bersedia ditempatkan di area operasi lapangan',
                    'Memahami standar K3 dan keselamatan kerja',
                ],
                'status' => 'buka',
            ],
            [
                'id' => 2,
                'judul' => 'Geologis Eksplorasi',
                'divisi' => 'Hulu',
                'lokasi' => 'Cepu, Jawa Tengah',
                'deskripsi' => 'Menganalisis data seismik dan batuan untuk menentukan titik pengeboran baru.',
                'persyaratan' => [
                    'Minimal S1 Teknik Geologi atau Geofisika',
                    'IPK minimal 3.00',
                    'Mampu menganalisis data seismik dan log sumur',
                    'Menguasai software pemetaan geologi',
                    'Bersedia melakukan survei lapangan',
                ],
                'status' => 'penuh',
            ],
            [
                'id' => 3,
                'judul' => 'Operator Kilang',
                'divisi' => 'Hilir',
                'lokasi' => 'Cilacap, Jawa Tengah',
                'deskripsi' => 'Mengoperasikan dan mengawasi unit pengolahan minyak mentah di kilang.',
                'persyaratan' => [
                    'Lulusan D3 atau S1 Teknik Kimia',
                    'IPK minimal 2.75',
                    'Bersedia bekerja dengan sistem shift',
                    'Sehat jasmani dan rohani',
                    'Teliti dan disiplin terhadap prosedur keselamatan',
                ],
                'status' => 'penuh',
            ],
            [
                'id' => 4,
                'judul' => 'Staf Distribusi dan Logistik BBM',
                'divisi' => 'Hilir',
                'lokasi' => 'Surabaya, Jawa Timur',
                'deskripsi' => 'Mengatur jadwal pengiriman BBM dan gas ke SPBU dan depot.',
                'persyaratan' => [
                    'Minimal S1 Teknik Industri atau Manajemen Logistik',
                    'IPK minimal 3.00',
                    'Memahami perencanaan rute dan jadwal pengiriman',
                    'Menguasai Microsoft Excel',
                    'Mampu bekerja di bawah tekanan target waktu',
                ],
                'status' => 'buka',
            ],
            [
                'id' => 5,
                'judul' => 'Engineer Pembangkit Surya',
                'divisi' => 'Energi Baru Terbarukan',
                'lokasi' => 'Kupang, NTT',
                'deskripsi' => 'Merancang dan merawat PLTS di wilayah 3T.',
                'persyaratan' => [
                    'Minimal S1 Teknik Elektro atau Teknik Energi',
                    'IPK minimal 3.00',
                    'Memahami sistem fotovoltaik dan inverter',
                    'Bersedia ditempatkan di wilayah 3T',
                    'Mampu membaca gambar teknik dan single line diagram',
                ],
                'status' => 'buka',
            ],
            [
                'id' => 6,
                'judul' => 'Peneliti Bioenergi',
                'divisi' => 'Riset & Inovasi',
                'lokasi' => 'Jakarta',
                'deskripsi' => 'Meneliti pengembangan biofuel dan hidrogen hijau bersama kampus mitra.',
                'persyaratan' => [
                    'Minimal S2 Teknik Kimia atau Teknik Energi',
                    'Memiliki publikasi ilmiah',
                    'Pengalaman riset biofuel atau hidrogen hijau',
                    'Mampu menulis laporan dan jurnal berbahasa Inggris',
                    'Bersedia bekerja sama dengan tim peneliti kampus',
                ],
                'status' => 'penuh',
            ],
            [
                'id' => 7,
                'judul' => 'Spesialis HSE (Keselamatan dan Lingkungan)',
                'divisi' => 'Keberlanjutan',
                'lokasi' => 'Jakarta',
                'deskripsi' => 'Memastikan operasi perusahaan memenuhi standar K3 dan aturan lingkungan.',
                'persyaratan' => [
                    'Minimal S1 K3 atau Teknik Lingkungan',
                    'IPK minimal 3.00',
                    'Memahami regulasi K3 dan lingkungan hidup',
                    'Sertifikasi Ahli K3 menjadi nilai plus',
                    'Bersedia melakukan inspeksi ke lokasi operasi',
                ],
                'status' => 'buka',
            ],
            [
                'id' => 8,
                'judul' => 'Web Developer',
                'divisi' => 'Teknologi Informasi',
                'lokasi' => 'Jakarta',
                'deskripsi' => 'Mengembangkan dan merawat portal digital perusahaan.',
                'persyaratan' => [
                    'Minimal S1 Informatika atau Sistem Informasi',
                    'Menguasai HTML, CSS, dan JavaScript',
                    'Menguasai PHP dan MySQL',
                    'Memahami Git dan GitHub',
                    'Memiliki portofolio proyek web',
                ],
                'status' => 'buka',
            ],
        ];

        foreach ($data as $row) {
            $row['persyaratan'] = implode("\n", $row['persyaratan']);
            Lowongan::updateOrCreate(['id' => $row['id']], $row);
        }
    }
}
