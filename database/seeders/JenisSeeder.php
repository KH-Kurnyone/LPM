<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class JenisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        collect([

            [
                'jenis_pengaduan'=>'Agama',
            ],
            [
                'jenis_pengaduan'=>'Ekonomi dan Keuangan',
            ],
            [
                'jenis_pengaduan'=>'Kesehatan',
            ],
            [
                'jenis_pengaduan'=>'Ketertiban',
            ],
            [
                'jenis_pengaduan'=>'Lingkungan',
            ],
            [
                'jenis_pengaduan'=>'Pembangunan',
            ],
            [
                'jenis_pengaduan'=>'Pertanian',
            ],
            [
                'jenis_pengaduan'=>'Kekerasan',
            ],
            [
                'jenis_pengaduan'=>'Olahraga',
            ],
            [
                'jenis_pengaduan'=>'Lingkungan',
            ],
            [
                'jenis_pengaduan'=>'Kegiatan',
            ],
            [
                'jenis_pengaduan'=>'Adat Daerah',
            ],
            [
                'jenis_pengaduan'=>'lainnya',
            ],

            ])->each(function($kategori){
                Kategori::create($kategori);
            });
    }
}
