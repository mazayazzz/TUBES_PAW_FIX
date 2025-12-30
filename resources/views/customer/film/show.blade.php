@extends('customer-layout')

@section('customertitle', 'Detail Film | My Cinema App')

@section('contentcustomer')
    <div class="container mx-auto mt-12">
        <div class="film-detail">
            <!-- Menampilkan Poster -->
            <img src="{{ asset($film->poster ?? 'images/default.jpg') }}" alt="{{ $film->judul }}" class="film-image">
            
            <div class="film-info">
                <h2 class="film-title">{{ $film->judul }}</h2>
                <p class="film-description">{{ $film->genre }} | {{ $film->durasi }} menit | Rating: {{ $film->rating }}/10</p>
                
                <div class="film-actions">
                    @if($film->trailer_link)
                        <a href="{{ $film->trailer_link }}" target="_blank">
                            <button class="action-btn">Lihat Trailer</button>
                        </a>
                    @else
                        <button class="action-btn" disabled>Tidak Ada Trailer</button>
                    @endif
                    
                    <!-- Tombol Beli Tiket yang mengarah ke halaman pemesanan -->
                    <a href="{{ route('customer.pemesanan.create', $film->id_film) }}">
                        <button class="action-btn">Beli Tiket</button>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

<style>
    .film-detail {
        display: flex;
        gap: 20px;
        padding: 20px;
    }

    .film-info {
        max-width: 600px;
    }

    .film-title {
        font-size: 2rem;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .film-description {
        font-size: 1.2rem;
        margin-bottom: 10px;
    }

    .film-image {
        max-width: 400px;
        width: 100%;
        height: auto;
        object-fit: cover;
        border-radius: 8px;
    }

    .film-actions {
        margin-top: 20px;
        display: flex;
        gap: 10px;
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
</style>
