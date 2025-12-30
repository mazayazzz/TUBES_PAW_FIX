<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Film;
use App\Models\Lokasi;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
                    AdminUserSeeder::class,
                ]);

        // ================== FILM DUMMY ==================
        Film::insert([
            // ================== LAGI TAYANG ==================
            [
                'judul' => 'Avengers: Endgame',
                'durasi' => 181,
                'genre' => 'Action',
                'rating' => 8.5,
                'harga_tiket' => 50000,
                'poster' => 'images/avengers.jpg',
                'trailer_link' => 'https://www.youtube.com/watch?v=TcMBFSGVi1c',
                'status' => 'lagi_tayang'
            ],
            [
                'judul' => 'Joker',
                'durasi' => 122,
                'genre' => 'Drama',
                'rating' => 8.7,
                'harga_tiket' => 45000,
                'poster' => 'images/joker.jpg',
                'trailer_link' => 'https://www.youtube.com/watch?v=zAGVQLHvwOY',
                'status' => 'lagi_tayang'
            ],
            [
                'judul' => 'Frozen II',
                'durasi' => 103,
                'genre' => 'Animation',
                'rating' => 7.8,
                'harga_tiket' => 40000,
                'poster' => 'images/frozen2.jpg',
                'trailer_link' => 'https://www.youtube.com/watch?v=Zi4LMpSDccc',
                'status' => 'lagi_tayang'
            ],
            [
                'judul' => 'Spider-Man: No Way Home',
                'durasi' => 148,
                'genre' => 'Action',
                'rating' => 8.3,
                'harga_tiket' => 55000,
                'poster' => 'images/spiderman.jpg',
                'trailer_link' => 'https://www.youtube.com/watch?v=JfVOs4VSpmA',
                'status' => 'lagi_tayang'
            ],
            [
                'judul' => 'Interstellar',
                'durasi' => 169,
                'genre' => 'Sci-Fi',
                'rating' => 8.6,
                'harga_tiket' => 50000,
                'poster' => 'images/interstellar.jpg',
                'trailer_link' => 'https://www.youtube.com/watch?v=zSWdZVtXT7E',
                'status' => 'lagi_tayang'
            ],
            [
                'judul' => 'The Dark Knight',
                'durasi' => 152,
                'genre' => 'Action',
                'rating' => 9.0,
                'harga_tiket' => 55000,
                'poster' => 'images/darkknight.jpg',
                'trailer_link' => 'https://www.youtube.com/watch?v=EXeTwQWrcwY',
                'status' => 'lagi_tayang'
            ],

            // ================== AKAN TAYANG ==================
            [
                'judul' => 'Avatar 3',
                'durasi' => 190,
                'genre' => 'Sci-Fi',
                'rating' => 0,
                'harga_tiket' => 60000,
                'poster' => 'images/avatar3.jpg',
                'trailer_link' => 'https://www.youtube.com/watch?v=d9MyW72ELq0',
                'status' => 'akan_tayang'
            ],
            [
                'judul' => 'Deadpool 3',
                'durasi' => 130,
                'genre' => 'Action',
                'rating' => 0,
                'harga_tiket' => 55000,
                'poster' => 'images/deadpool3.jpg',
                'trailer_link' => 'https://www.youtube.com/watch?v=uJMCNJP2ipI',
                'status' => 'akan_tayang'
            ],
            [
                'judul' => 'Mission Impossible 8',
                'durasi' => 145,
                'genre' => 'Action',
                'rating' => 0,
                'harga_tiket' => 60000,
                'poster' => 'images/mi8.jpg',
                'trailer_link' => 'https://www.youtube.com/watch?v=fsQgc9pCyDU',
                'status' => 'akan_tayang'
            ],
        ]);

        // ================== LOKASI DUMMY ==================
        Lokasi::insert([
            [
                'nama_lokasi' => 'Lapangan Monas - Jakarta Pusat',
                'kapasitas' => 500,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lokasi' => 'Taman Ismail Marzuki - Jakarta Pusat',
                'kapasitas' => 300,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lokasi' => 'Pantai Ancol - Jakarta Utara',
                'kapasitas' => 600,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lokasi' => 'Lapangan Aldiron Pancoran - Jakarta Selatan',
                'kapasitas' => 350,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lokasi' => 'RPTRA Kalijodo - Jakarta Barat',
                'kapasitas' => 250,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lokasi' => 'GOR Cempaka Putih - Jakarta Pusat',
                'kapasitas' => 400,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

                // ================== JADWAL DUMMY ==================
        $films = Film::where('status', 'lagi_tayang')->get();

        $jadwal = [];

        foreach ($films as $i => $film) {
            $jadwal[] = [
                'id_film' => $film->id_film,
                'waktu_pemutaran' => Carbon::now()->addDays($i)->setTime(18, 30),
            ];

            $jadwal[] = [
                'id_film' => $film->id_film,
                'waktu_pemutaran' => Carbon::now()->addDays($i)->setTime(21, 00),
            ];
        }

        DB::table('jadwal')->insert($jadwal);
    }
}
