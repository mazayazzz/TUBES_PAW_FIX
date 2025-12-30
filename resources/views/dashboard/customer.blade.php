@extends('customer-layout')

@section('title', 'Dashboard Customer')

@section('contentcustomer')
<h2 class="text-2xl font-semibold mb-6" style="color:#CFAB7A">
    Selamat datang di MyCinema, {{ auth()->user()->name }}
</h2>

<button id="profile-toggle" class="text-white bg-[#ffffff] p-4 rounded-full fixed top-3 right-6 z-50">
    <a href="{{ route('customer.profile.index') }}">
        <i class="fas fa-user-circle login-icon text-4xl"></i>
    </a>
    <span class="tooltip-text">My Profile</span>
</button>

<div class="content">
    <h1 class="text-3xl font-semibold text-white mb-6">Lagi Tayang</h1>

    <div class="film-container">
        @foreach ($films as $film)
            <div class="film-card">
                <img
                    src="{{ asset($film->poster ?? 'images/default.jpg') }}"
                    alt="{{ $film->judul }}"
                    class="film-image"
                >

                <div class="film-detail">
                    <h3 class="film-title">{{ $film->judul }}</h3>

                    <div class="film-info">
                        <p>⭐ {{ number_format($film->rating, decimals: 1) }}/10</p>
                        <span class="film-format">2D-3D</span>
                        <span class="film-duration">{{ $film->durasi }} menit</span>
                    </div>

                    <p class="film-price">Harga Tiket: Rp. {{ number_format($film->harga_tiket, 2, ',', '.') }}</p>

                    <div class="film-actions">
                        @if($film->trailer_link)
                            <a href="{{ $film->trailer_link }}" target="_blank">
                                <button class="action-btn">Lihat Trailer</button>
                            </a>
                        @endif

                        <a href="{{ route('customer.customer.pemesanan.create', $film->id_film) }}">
                            <button class="action-btn">Beli Tiket</button>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

    <style>
        /* Styling untuk card film */

#profile-toggle {
        position: fixed; /* Tombol tetap di kanan atas */
        top: 1rem; /* Menjaga jarak dari atas */
        right: 1.5rem; /* Menjaga jarak dari kanan */
        z-index: 50;
    }

    /* Styling untuk tooltip */
    .tooltip-text {
        position: absolute;
        top: 50%;
        right: 110%; /* Menempatkan tooltip sedikit ke kanan dari ikon */
        transform: translateY(-50%);
        background-color: rgba(0, 0, 0, 0.7);
        color: white;
        padding: 5px 10px;
        border-radius: 5px;
        font-size: 1rem;
        white-space: nowrap;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.3s ease, visibility 0.3s ease;
    }

    /* Menampilkan tooltip saat hover */
    #profile-toggle:hover .tooltip-text {
        opacity: 1;
        visibility: visible;
    }

        .content {
            background: linear-gradient(135deg, ##9f0a34 0%, #760032 100%);
            color: #fff;
            padding: 140px;
            text-align: center;
        }

        /* Film container untuk menata card */
        .film-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            justify-items: center;
            margin-top: 20px;
        }

        /* Styling untuk film card */
        .film-card {
    position: relative;
    width: 100%;
    max-width: 300px;
    aspect-ratio: 9/16; /* Rasio 9:16 */
    background-color: #000;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.6);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.film-card:hover {
    transform: scale(1.05); /* Efek zoom pop-up */
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3); /* Shadow lebih besar saat hover */
}

.film-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 8px;
}

/* Styling overlay dengan tulisan 'Lagi Tayang' */
.overlay {
    position: absolute;
    top: 10px;
    left: 10px;
    background-color: rgba(0, 0, 0, 0.5);
    color: white;
    padding: 8px 12px;
    border-radius: 4px;
}

.label {
    font-size: 1.2rem;
    font-weight: bold;
}

/* Styling untuk film detail */
.film-detail {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: rgba(0, 0, 0, 0.6);
    color: white;
    padding: 16px;
    border-top: 2px solid #fff;
    visibility: hidden;
    opacity: 0;
    transition: visibility 0.3s, opacity 0.3s;
}

.film-card:hover .film-detail {
    visibility: visible;
    opacity: 1;
}

.film-title {
    font-size: 1.2rem;
    font-weight: bold;
    margin-bottom: 8px;
}

.film-info {
    display: flex;
    justify-content: space-between;
    font-size: 1rem;
    margin-bottom: 8px;
}

.film-format {
    font-weight: bold;
}

.film-duration {
    font-weight: lighter;
}

        /* Styling overlay dengan tulisan 'Lagi Tayang' */
        .overlay {
            position: absolute;
            top: 10px;
            left: 10px;
            background-color: rgba(0, 0, 0, 0.5);
            color: white;
            padding: 8px 12px;
            border-radius: 4px;
        }

        .label {
            font-size: 1.2rem;
            font-weight: bold;
        }
        .film-actions {
    display: flex;
    justify-content: space-between;
}

.action-btn {
    background-color: #CFAB7A;
    color: white;
    padding: 8px 12px;
    border-radius: 8px;
    font-size: 1rem;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.action-btn:hover {
    background-color: #000;
}

        /* Responsif untuk perangkat kecil */
        @media (max-width: 768px) {
            .film-container {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 480px) {
            .film-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
