<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Jadwal extends Model
{
    use HasFactory;

    protected $table = 'jadwal';
    protected $primaryKey = 'id_jadwal';
    public $timestamps = false;

    protected $fillable = [
        'id_film',
        'waktu_pemutaran'
    ];

    public function film()
{
    return $this->belongsTo(\App\Models\Film::class, 'id_film', 'id_film');
}


    public function lokasi()
{
    return $this->belongsTo(Lokasi::class, 'id_lokasi');
}

}
