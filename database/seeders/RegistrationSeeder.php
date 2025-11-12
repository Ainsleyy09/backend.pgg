<?php

namespace Database\Seeders;

use App\Models\Registration;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RegistrationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Registration::create([
            'user_id' => 2,
            'schedule_id' => 1,
            'order_number' => "PGG-001",
            'name' => 'Siti Aisyah',
            'region' => 'Palembang',
            'phone' => '+6288287119881',
            'email' => 'ichacaa09@gmail.com',
            'instagram' => '@ahmadfauzi',
            'status' => 'menunggu',
        ]);

        Registration::create([
            'user_id' => 2,
            'schedule_id' => 2,
            'order_number' => "PGG-002",
            'name' => 'Tiara Cahya Maulizah Nabila',
            'region' => 'Jakarta',
            'phone' => '+6281281181417',
            'email' => 'nbila11@gmail.com',
            'instagram' => '@sitirahma',
            'status' => 'dikonfirmasi',
        ]);

        Registration::create([
            'user_id' => 3,
            'schedule_id' => 3,
            'order_number' => "PGG-003",
            'name' => 'Muhammad Yogi Saputra',
            'region' => 'Bandung',
            'phone' => '+62895370648331',
            'email' => 'yogi@gmail.com',
            'instagram' => '@budisantoso',
            'status' => 'selesai',
        ]);

        Registration::create([
            'user_id' => 4,
            'schedule_id' => 4,
            'order_number' => "PGG-004",
            'name' => 'Fadly Adriano Sianturi',
            'region' => 'Surabaya',
            'phone' => '+6285368108239',
            'email' => 'fadly@gmail.com',
            'instagram' => '@rinalestari',
            'status' => 'batal',
        ]);
    }
}
