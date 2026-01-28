<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Kategori;
use App\Models\Gambar;
use App\Models\Tanggapan;

class Pengaduan extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class,'id_kategori','id');
    }

    public function gambar()
    {
        return $this->hasMany(Gambar::class, 'id_pengaduan', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user','id');
    }

    public function tanggapan()
    {
        return $this->hasMany(Tanggapan::class, 'id_pengaduan', 'id');
    }

}
