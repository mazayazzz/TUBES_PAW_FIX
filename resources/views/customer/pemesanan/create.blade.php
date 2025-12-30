@extends('customer-layout')

@section('title', 'Pemesanan Tiket')

@section('contentcustomer')
@php
    $bg = isset($film->poster) ? asset($film->poster) : '';
@endphp

<div class="pemesanan-bg" style="--bg-url: url('{{ $bg }}');">
    <div class="pemesanan-center">
        <div class="pemesanan-page">

            <h2 class="page-title">Pilih Sesi Tayang & Lokasi</h2>
            <p class="page-subtitle">
                Tentukan jadwal, bioskop, dan jumlah tiket sebelum melanjutkan pembayaran
            </p>

            <form action="{{ route('customer.customer.pemesanan.store') }}" method="POST" class="form-card">
                @csrf
                <input type="hidden" name="id_film" value="{{ $film->id_film }}">

                <div class="mb-4">
                    <label>Jadwal</label>
                    <select name="id_jadwal" required>
                        @foreach($jadwals as $jadwal)
                            <option value="{{ $jadwal->id_jadwal }}">
                                {{ $jadwal->waktu_pemutaran }} – {{ $jadwal->film->judul }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label>Lokasi</label>
                    <select name="id_lokasi" required>
                        @foreach($lokasis as $lokasi)
                            <option value="{{ $lokasi->id_lokasi }}">
                                {{ $lokasi->nama_lokasi }} ({{ $lokasi->kapasitas }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-5">
                    <label>Jumlah Tiket</label>
                    <input type="number" name="jumlah_tiket" min="1" max="10" required>
                </div>

                <button type="submit" class="action-btn">
                    Lanjut ke Pembayaran
                </button>
            </form>

        </div>
    </div>
</div>
@endsection


<style>
@import url('https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Inter:wght@400;600&display=swap');

/* Background poster blur */
.pemesanan-bg{
    position: relative;
    min-height:50vh;
}

.pemesanan-bg::before{
    content:"";
    position: absolute;
    inset: 0;
    background-image: var(--bg-url);
    background-size: cover;
    background-position: center;
    filter: blur(20px) saturate(1.05);
    transform: scale(1);
}

/* Center container */
.pemesanan-center{
    position: relative;
    z-index: 2;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px;
}

.pemesanan-page{
    width: 100%;
    max-width: 720px;
}

/* Title */
.page-title{
    font-family: "Cinzel", serif;
    font-size: 2.3rem;
    color: #ffffff;
    margin-bottom: 8px;
    text-shadow: 0 6px 20px rgba(0,0,0,.45);
}

.page-subtitle{
    font-family: "Inter", sans-serif;
    color: rgba(255,255,255,.85);
    margin-bottom: 20px;
}

/* Form card (tetap dipakai, tapi ini SATU-SATUNYA background) */
.form-card{
    background: rgba(255,255,255,0.92);
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 12px 30px rgba(0,0,0,.25);
}

/* Inputs */
.pemesanan-page label{
    font-family: "Inter", sans-serif;
    font-weight: 600;
    color: #9f874d;
}

.pemesanan-page input,
.pemesanan-page select{
    width: 100%;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #CFAB7A;
    margin-top: 6px;
    margin-bottom: 12px;
    font-family: "Inter", sans-serif;
}

/* Button */
.action-btn{
    padding: 10px 18px;
    border-radius: 8px;
    background: #CFAB7A;
    color: #fff;
    border: none;
    cursor: pointer;
}

.action-btn:hover{
    background: #b89461;
}
</style>
