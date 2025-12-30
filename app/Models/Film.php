<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Database\Eloquent\Model;
use App\Models\Jadwal;

class Film extends Model
{
    use HasFactory; 

    protected $table = 'film';
    protected $primaryKey = 'id_film';
    public $timestamps = false;
    protected $casts = [
    'rating' => 'float',
];


    protected $fillable = [
        'judul',
        'durasi',
        'genre',
        'rating',
        'poster',
        'trailer_link',
        'harga_tiket',
        'status'
    ];

    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'id_film');
    }
}
