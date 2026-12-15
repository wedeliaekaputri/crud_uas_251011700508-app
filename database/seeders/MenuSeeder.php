<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'kode_menu' => 'MN-001',
                'gambar' => 'Bibimbap.jpg',
                'nama_menu' => 'Bibimbap',
                'kategori' => 'Rice Bowl',
                'harga' => 48000,
                'deskripsi' => 'Nasi hangat dengan aneka sayuran tumis, daging cincang, telur, dan saus gochujang khas Korea.',
                'level_pedas' => 'Level 1 (Mild)',
            ],
            [
                'kode_menu' => 'MN-002',
                'gambar' => 'Bokkeumbap.jpg',
                'nama_menu' => 'Bokkeumbap',
                'kategori' => 'Rice Bowl',
                'harga' => 45000,
                'deskripsi' => 'Nasi goreng ala Korea yang dimasak dengan bumbu gurih, potongan daging, dan topping telur.',
                'level_pedas' => 'Level 2 (Medium)',
            ],
            [
                'kode_menu' => 'MN-003',
                'gambar' => 'Bulgogi.jpg',
                'nama_menu' => 'Bulgogi',
                'kategori' => 'Main Course',
                'harga' => 58000,
                'deskripsi' => 'Irisan daging sapi pilihan dengan marinasi manis gurih khas Korea yang dimasak hingga harum.',
                'level_pedas' => 'Level 0 (Tidak Pedas)',
            ],
            [
                'kode_menu' => 'MN-004',
                'gambar' => 'Japchae.jpg',
                'nama_menu' => 'Japchae',
                'kategori' => 'Noodles',
                'harga' => 44000,
                'deskripsi' => 'Soun ubi khas Korea yang kenyal, ditumis bersama sayuran segar dan saus wijen gurih manis.',
                'level_pedas' => 'Level 0 (Tidak Pedas)',
            ],
            [
                'kode_menu' => 'MN-005',
                'gambar' => 'Jjjangmyeon.jpg',
                'nama_menu' => 'Jjajangmyeon',
                'kategori' => 'Noodles',
                'harga' => 47000,
                'deskripsi' => 'Mi khas Korea dengan siraman saus pasta kedelai hitam gurih manis dan potongan daging.',
                'level_pedas' => 'Level 0 (Tidak Pedas)',
            ],
            [
                'kode_menu' => 'MN-006',
                'gambar' => 'Kimbap.jpg',
                'nama_menu' => 'Kimbap',
                'kategori' => 'Snack & Roll',
                'harga' => 36000,
                'deskripsi' => 'Gulungan nasi berbumbu minyak wijen dalam lembaran rumput laut dengan isian sayur, telur, dan daging.',
                'level_pedas' => 'Level 0 (Tidak Pedas)',
            ],
            [
                'kode_menu' => 'MN-007',
                'gambar' => 'Latte.jpg',
                'nama_menu' => 'Korean Iced Latte',
                'kategori' => 'Minuman',
                'harga' => 28000,
                'deskripsi' => 'Perpaduan kopi espresso dan susu dingin yang lembut serta menyegarkan.',
                'level_pedas' => null,
            ],
            [
                'kode_menu' => 'MN-008',
                'gambar' => 'Mandu.jpg',
                'nama_menu' => 'Mandu',
                'kategori' => 'Snack & Roll',
                'harga' => 34000,
                'deskripsi' => 'Pangsit khas Korea dengan isian gurih yang disajikan hangat sebagai teman makan utama.',
                'level_pedas' => 'Level 1 (Mild)',
            ],
            [
                'kode_menu' => 'MN-009',
                'gambar' => 'Rapokki.jpg',
                'nama_menu' => 'Rapokki',
                'kategori' => 'Street Food',
                'harga' => 46000,
                'deskripsi' => 'Perpaduan tteokbokki kenyal dan ramyeon dalam kuah saus pedas manis gurih yang nampol.',
                'level_pedas' => 'Level 3 (Pedas)',
            ],
            [
                'kode_menu' => 'MN-010',
                'gambar' => 'Strawberry Smoothies.jpg',
                'nama_menu' => 'Strawberry Smoothies',
                'kategori' => 'Minuman',
                'harga' => 32000,
                'deskripsi' => 'Smoothie stroberi segar dengan tekstur creamy dan rasa manis asam yang pas.',
                'level_pedas' => null,
            ],
            [
                'kode_menu' => 'MN-011',
                'gambar' => 'Sundubu Jigae.jpg',
                'nama_menu' => 'Sundubu Jigae',
                'kategori' => 'Soup & Stew',
                'harga' => 49000,
                'deskripsi' => 'Sup tahu sutra lembut berkuah hangat pedas gurih yang cocok disantap selagi panas.',
                'level_pedas' => 'Level 2 (Medium)',
            ],
            [
                'kode_menu' => 'MN-012',
                'gambar' => 'Tteokbokki.jpg',
                'nama_menu' => 'Tteokbokki',
                'kategori' => 'Street Food',
                'harga' => 35000,
                'deskripsi' => 'Kue beras kenyal khas Korea yang dimasak dengan saus pedas manis ikonik.',
                'level_pedas' => 'Level 3 (Pedas)',
            ],
        ];

        foreach ($items as $item) {
            Menu::updateOrCreate(
                ['kode_menu' => $item['kode_menu']],
                $item
            );
        }
    }
}