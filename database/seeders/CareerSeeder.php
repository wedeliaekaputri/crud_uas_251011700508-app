<?php

namespace Database\Seeders;

use App\Models\Career;
use Illuminate\Database\Seeder;

class CareerSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'nomor' => '01',
                'divisi' => 'KITCHEN',
                'posisi' => 'Kitchen & Prep Crew',
                'deskripsi' => 'Menyiapkan bahan hidangan Korea, meracik saus, serta menjaga cita rasa masakan, ketepatan porsi, dan kebersihan area dapur.',
                'poin_1' => 'Min. lulusan SMA/SMK sederajat',
                'poin_2' => 'Rapi, cekatan, dan siap kerja tim',
                'poin_3' => 'Gaji pokok + tunjangan shift & makan kru',
                'is_active' => true,
            ],
            [
                'nomor' => '02',
                'divisi' => 'OUTLET',
                'posisi' => 'Service & Cashier',
                'deskripsi' => 'Menyambut dan melayani tamu di outlet, membantu rekomendasi menu dan level pedas, serta memproses transaksi pembayaran.',
                'poin_1' => 'Ramah, teliti, dan komunikatif',
                'poin_2' => 'Siap shift sesuai jadwal operasional outlet',
                'poin_3' => 'Gaji pokok + tunjangan kehadiran & insentif',
                'is_active' => true,
            ],
            [
                'nomor' => '03',
                'divisi' => 'CREATIVE',
                'posisi' => 'Content Creator & Sosmed',
                'deskripsi' => 'Memproduksi konten foto dan video kuliner, reels Instagram, copywriting menu, serta ide promosi kreatif untuk OPPA EATS.',
                'poin_1' => 'Memiliki portofolio desain, foto, atau video',
                'poin_2' => 'Aktif mengikuti tren kuliner & drama Korea',
                'poin_3' => 'Gaji pokok + tunjangan transport & konten',
                'is_active' => true,
            ],
        ];

        foreach ($items as $item) {
            Career::updateOrCreate(
                ['posisi' => $item['posisi']],
                $item
            );
        }
    }
}
