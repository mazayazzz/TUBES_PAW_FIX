<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Bioskop - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #fff;
        }

        header {
            background: linear-gradient(90deg, #fb6602, #f6a705); /* oranye utama + aksen */
            color: #fff;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }

        header h1 {
            margin: 0;
            font-size: 26px;
        }

        header p {
            margin: 4px 0 0;
            font-size: 14px;
        }

        .container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 20px 40px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
        }

        .card {
            background-color: #ffffff;
            padding: 25px;
            text-align: center;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.12);
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
            text-decoration: none;
            color: #555555;
            border-top: 4px solid #fb6602; /* aksen oranye */
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.18);
            border-top-color: #f6a705;
        }

        .card i {
            font-size: 36px;
            margin-bottom: 10px;
            color: #fb6602;
        }

        .card div {
            font-size: 15px;
            font-weight: 600;
        }

        .logout-wrapper {
            margin-top: 30px;
            text-align: right;
        }

        .logout-btn {
            display: inline-block;
            padding: 10px 22px;
            background-color: #fb6602;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: background-color 0.2s ease, transform 0.1s ease;
        }

        .logout-btn:hover {
            background-color: #f6a705;
            transform: translateY(-1px);
        }

        .logout-btn:active {
            transform: translateY(0);
        }

        @media (max-width: 600px) {
            header h1 {
                font-size: 22px;
            }
            .container {
                padding: 0 16px 30px;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>Selamat datang, {{ auth()->user()->name }}</h1>
        <p>Dashboard Admin MyCinema</p>
    </header>

    <div class="container">
        <div class="grid">
            <a class="card" href="{{ route('admin.film.index') }}">
                <i class="fas fa-film"></i>
                <div>Kelola Film</div>
            </a>
            <a class="card" href="{{ route('admin.jadwal.index') }}">
                <i class="fas fa-clock"></i>
                <div>Kelola Jadwal</div>
            </a>
            <a class="card" href="{{ route('admin.lokasi.index') }}"> <!-- Ganti studio.index dengan lokasi.index -->
                <i class="fas fa-building"></i> <!-- Ganti ikon studio dengan ikon lokasi -->
                <div>Kelola Lokasi</div> <!-- Ganti teks Studio menjadi Lokasi -->
            </a>
            <a class="card" href="{{ route('admin.pelanggan.index') }}">
                <i class="fas fa-users"></i>
                <div>Data Pelanggan</div>
            </a>
            <a class="card" href="{{ route('admin.detail-tiket.index') }}">
                <i class="fas fa-ticket-alt"></i>
                <div>Data Detail Tiket</div>
            </a>
        </div>

        <div class="logout-wrapper">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    Logout
                </button>
            </form>
        </div>
    </div>
</body>
</html>
