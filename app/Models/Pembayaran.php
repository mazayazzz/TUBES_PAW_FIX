<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = [
        'id_detail_tiket',
        'id_pemesanan',
        'id_user',
        'nama_pembayar',
        'total_harga',
        'metode_pembayaran',
        'bukti_pembayaran',
        'status_pembayaran',
        'tanggal_pembayaran',
    ];

    public function detailTiket()
{
    return $this->belongsTo(DetailTiket::class, 'id_detail_tiket');
}

    public function pemesanan()
    {
        return $this->belongsTo(\App\Models\DetailTiket::class, 'id_pemesanan', 'id_pemesanan');
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'id_user');
    }
}
