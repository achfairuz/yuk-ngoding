<?php

namespace Database\Seeders;

use App\Models\PricingPackage;
use Illuminate\Database\Seeder;

class PricingPackageSeeder extends Seeder
{
    /**
     * Paket harga contoh (Rupiah). Aman dijalankan ulang.
     */
    public function run(): void
    {
        $packages = [
            // Web App
            ['Web App', 'Starter', 2500000, 'mulai dari', false, [
                'Login & dashboard admin',
                'CRUD sampai 3 modul',
                'Database MySQL / PostgreSQL',
                'Revisi 3x',
            ]],
            ['Web App', 'Business', 6000000, 'mulai dari', true, [
                'CRUD sampai 8 modul',
                'Role & hak akses',
                'Laporan & export data',
                'Integrasi API / payment gateway',
                'Bantu deploy + garansi bug 1 bulan',
            ]],

            // Mobile App
            ['Mobile App', 'Starter', 3500000, 'mulai dari', false, [
                'Android (Flutter / React Native)',
                'Sampai 6 halaman',
                'Integrasi API sederhana',
                'Revisi 3x',
            ]],
            ['Mobile App', 'Pro', 8000000, 'mulai dari', true, [
                'Android & iOS',
                'Login, notifikasi, dan backend API',
                'Desain UI custom',
                'Bantu rilis ke Play Store',
                'Garansi bug 1 bulan',
            ]],

            // Landing Page
            ['Landing Page', 'Basic', 500000, 'mulai dari', false, [
                '1 halaman responsif',
                'Desain modern siap pakai',
                'Tombol WhatsApp & form kontak',
                'Revisi 2x',
            ]],
            ['Landing Page', 'Pro', 1200000, 'mulai dari', true, [
                'Sampai 5 section custom',
                'Animasi & optimasi kecepatan',
                'SEO dasar',
                'Bantu deploy ke hosting',
                'Revisi 4x',
            ]],

            // Tugas & Skripsi
            ['Tugas & Skripsi', 'Tugas Kuliah', 150000, 'mulai dari', false, [
                'Tugas pemrograman / praktikum',
                'Penjelasan alur kode',
                'Revisi minor',
            ]],
            ['Tugas & Skripsi', 'Skripsi / TA', 1500000, 'mulai dari', true, [
                'Aplikasi sesuai judul skripsi',
                'Source code rapi & terdokumentasi',
                'Bimbingan memahami program',
                'Revisi sampai sidang',
            ]],
        ];

        foreach ($packages as $index => [$category, $name, $price, $priceNote, $isPopular, $features]) {
            PricingPackage::updateOrCreate(
                ['category' => $category, 'name' => $name],
                [
                    'price' => $price,
                    'price_note' => $priceNote,
                    'features' => implode("\n", $features),
                    'is_popular' => $isPopular,
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ],
            );
        }
    }
}
