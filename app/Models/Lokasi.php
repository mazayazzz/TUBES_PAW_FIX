<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Pemesanan;

class Lokasi extends Model
{
    // Tabel yang digunakan
    protected $table = 'lokasi';  
    protected $primaryKey = 'id_lokasi';  
    public $timestamps = true;  
    
    protected $fillable = [
        'nama_lokasi',  
        'kapasitas'     
    ];

    public function DetailTiket()
    {
        return $this->hasMany(DetailTiket::class, 'id_lokasi');
    }
}

