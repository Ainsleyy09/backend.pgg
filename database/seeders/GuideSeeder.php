<?php

namespace Database\Seeders;

use App\Models\Guide;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GuideSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Guide::create([
            'name' => 'Siti Aisyah',
            'phone' => '088287119881',
            'email' => 'ichacaa09@gmail.com',
            'bio' => 'Mahasiswa Politeknik Negeri Sriwijaya',
            'instagram' => '@slcca_',
            'photo' => 'https://png.pngtree.com/png-vector/20240603/ourmid/pngtree-female-lawyer-professional-worker-avatar-png-image_12604865.png'
        ]);

        Guide::create([
            'name' => 'Tiara Cahya Maulizah Nabila',
            'phone' => '081281181417',
            'email' => 'nbila11@gmail.com',
            'bio' => 'Mahasiswa Politeknik Negeri Sriwijaya',
            'instagram' => '@nbila11',
            'photo' => 'https://png.pngtree.com/png-vector/20230728/ourmid/pngtree-coworker-clipart-cartoon-female-employee-in-business-outfit-vector-png-image_6799765.png'
        ]);

        Guide::create([
            'name' => 'Muhammad Yogi Saputra',
            'phone' => '0895370648331',
            'email'=> 'yogisaputra@gmail.com',
            'bio' => 'Mahasiswa Politeknik Negeri Sriwijaya',
            'instagram' => '@yogisaputra',
            'photo' => 'https://i.pinimg.com/originals/41/6a/30/416a30f255221f52ce348aeadc5b201d.jpg'
        ]);

        Guide::create([
            'name' => 'Fadly Adrianto Sianturi',
            'phone' => '085368108239',
            'email' => 'fadlyadriano@gmail.com',
            'bio' => 'Mahasiswa Politeknik Negeri Sriwijaya',
            'instagram' => '@fadlyadriano',
            'photo' => 'https://cdns.klimg.com/resized/670x/g/p/o/potret_ganteng_zhang_linghe_saat_di_florence_tinggi_badannya_bikin_zhang_hao_zb1_heran/p/zhang_linghe-20250516-006-non_fotografer_kly.jpg'
        ]);
    }
}
