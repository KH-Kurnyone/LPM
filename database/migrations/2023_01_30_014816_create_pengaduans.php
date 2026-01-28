<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePengaduans extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_user')->nullable();
            $table->foreignId('id_kategori')->nullable();
            $table->string('judul_pengaduan','50')->nullable();
            $table->text('alamat')->nullable();
            $table->text('isi_laporan')->nullable();
            $table->enum('status_pengaduan',['ditinjau','proses','selesai'])->default('ditinjau');
            $table->date('tanggal')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pengaduans');
    }
}
