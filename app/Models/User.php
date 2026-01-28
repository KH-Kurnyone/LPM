<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use app\Models\Tanggapan;
use app\Models\Pengaduan;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    // protected $fillable = [
    //     'nik',
    //     'nama',
    //     'email',
    //     'password',
    //     'no_telepon',
    //     'alamat',
    //     'foto', 
    //     'role',
    // ];
    

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    protected $guarded = ['id'];

    public function pengaduan()
    {
        return $this->hasMany(Pengaduan::class,'id_user','id');
    }

    public function tanggapan()
    {
        return $this->hasMany(Tanggapan::class, 'id_user', 'id');
    }
}
