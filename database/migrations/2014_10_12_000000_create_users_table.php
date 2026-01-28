<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nik','16')->unique()->nullable();
            $table->string('nama');
            $table->string('username','50')->unique();
            $table->text('password');
            $table->string('no_telepon','16');
            $table->text('alamat');
            $table->text('foto')->nullable();
            $table->enum('role',['administrator','petugas','masyarakat'])->default('masyarakat');
            $table->enum('jk',['Laki-Laki','Perempuan']);
            $table->rememberToken();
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
        Schema::dropIfExists('users');
    }
}
