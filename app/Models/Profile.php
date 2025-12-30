<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    // Tentukan nama tabel jika tidak sesuai dengan konvensi
    protected $table = 'profiles';

    // Tentukan kolom yang boleh diisi melalui mass assignment
    protected $fillable = ['user_id', 'address', 'no_telp'];

    // Relasi one-to-one dengan User
    public function user()
    {
        return $this->belongsTo(User::class); // Menghubungkan Profile dengan User
    }
}
