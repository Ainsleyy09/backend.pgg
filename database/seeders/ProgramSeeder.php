<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Program::create([
            'name' => 'PASAR 16',
            'description' => 'Program tur berkeliling Pasar 16 Ilir untuk mengenal sejarah pasar tertua di Palembang dan interaksi budaya perdagangan lokal.',
            'payment_type' => 'awal',
            'duration' => '2 jam',
            'program_photo' => 'pasar16.jpg',
            'status' => 'aktif',
        ]);

        Program::create([
            'name' => 'PARA SAUDAGAR',
            'description' => 'Tur sore hari menjelajahi kawasan saudagar Palembang dengan kisah perdagangan zaman kolonial dan budaya sungai.',
            'payment_type' => 'akhir',
            'duration' => '3 jam',
            'program_photo' => 'parasaudagar.jpg',
            'status' => 'aktif',
        ]);
    }
}
