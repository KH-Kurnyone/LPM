<?php

namespace Database\Seeders;

use App\Models\Pengaduan;
use Illuminate\Database\Seeder;

class KotakmasukSeeder extends Seeder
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
                'id_user'=>'5',
                'id_kategori'=>'13',
                'judul_pengaduan'=>'Pencemaran Lingkungan',
                'alamat'=>'Dsn. Suka Asih RT25 RW06 Desa Padaringan Kec. Purwadadi Kab. Ciamis',
                'isi_laporan'=>'Akhir-akhir ini saya sering melihat orang membuang sampah sembarangan, saya harap kedepannya dari pihak desa memberikan sanksi lebih kepada pelaku tersebut supaya lingkungan semakin bersih',
                'status_pengaduan'=> 'ditinjau',
                'tanggal'=>'2023-02-17'
                
            ],
            [
                'id_user'=>'7',
                'id_kategori'=>'6',
                'judul_pengaduan'=>'Tidak Mendapatkan Bansos',
                'alamat'=>'Dsn. Suka Asih RT25 RW06 Desa Padaringan Kec. Purwadadi Kab. Ciamis',
                'isi_laporan'=>'Di rt saya, mengapa hanya saya yang tidak mendaptkan bantuan sosial',
                'status_pengaduan'=> 'ditinjau',
                'tanggal'=>'2023-02-17'
                
            ],
            [
                'id_user'=>'13',
                'id_kategori'=>'12',
                'judul_pengaduan'=>'Keributan',
                'alamat'=>'Dsn. Suka Asih RT25 RW06 Desa Padaringan Kec. Purwadadi Kab. Ciamis',
                'isi_laporan'=>'Akibat adanya bansos secara gratis, ibu-ibu di rt saya berebutan untuk mendapatkan bansos tersebut hingga ada yang pingsan akibat berdesak-desakan',
                'status_pengaduan'=> 'ditinjau',
                'tanggal'=>'2023-02-17'
                
            ],
            [
                'id_user'=>'16',
                'id_kategori'=>'13',
                'judul_pengaduan'=>'Lomba HUT RI',
                'alamat'=>'Dsn. Suka Asih RT25 RW06 Desa Padaringan Kec. Purwadadi Kab. Ciamis',
                'isi_laporan'=>'dalam rangka merayakan HUT RI ke-80, saya menyarankan untuk melaksanakan lomba antara RT',
                'status_pengaduan'=> 'ditinjau',
                'tanggal'=>'2023-02-17'
                
            ],
            [
                'id_user'=>'17',
                'id_kategori'=>'11',
                'judul_pengaduan'=>'Sawah Kebanjiran',
                'alamat'=>'Dsn. Suka Asih RT25 RW06 Desa Padaringan Kec. Purwadadi Kab. Ciamis',
                'isi_laporan'=>'Selokan disini meluap dan bendungannya jebol, mengakibatkan sawah kebanjiran',
                'status_pengaduan'=> 'ditinjau',
                'tanggal'=>'2023-02-17'
                
            ],
        ])->each(function($pengaduan){
            Pengaduan::create($pengaduan);
        });
    }
}
