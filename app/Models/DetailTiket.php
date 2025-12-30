<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTiket extends Model
{
    protected $table = 'detail_tiket';
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = true;

    protected $fillable = [
        'id_user',
        'id_jadwal',
        'jumlah_tiket',
        'total_harga',
        'id_lokasi',
        'id_film',
        'kode_tiket',
        'status_tiket'
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'id_user', 'id');
    }

    // Relasi ke Jadwal
    public function jadwal()
    {
        return $this->belongsTo(\App\Models\Jadwal::class, 'id_jadwal', 'id_jadwal');
    }

    // Relasi ke Lokasi
    public function lokasi()
    {
        return $this->belongsTo(\App\Models\Lokasi::class, 'id_lokasi', 'id_lokasi');
    }

    // Relasi ke Film
    public function film()
    {
        return $this->belongsTo(\App\Models\Film::class, 'id_film', 'id_film');
    }
}
