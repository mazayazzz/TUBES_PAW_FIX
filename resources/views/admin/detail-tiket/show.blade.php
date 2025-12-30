@extends('layout')

@section('title', 'Detail Tiket')
@section('header-title', 'Detail Tiket')

@section('content')
@php
    $harga = $detailTiket->film?->harga_tiket ?? 0;
    $total = $harga * ($detailTiket->jumlah_tiket ?? 0);
@endphp

<div class="max-w-lg mx-auto mt-6 bg-white p-6 rounded-xl shadow-lg">
    <h2 class="text-2xl font-bold mb-6 text-center">Detail Tiket</h2>

    <div class="grid grid-cols-2 gap-3 text-sm">
        <div class="font-semibold">Nama Pemesan</div>
        <div>{{ $detailTiket->user->name ?? '-' }}</div>

        <div class="font-semibold">Email</div>
        <div>{{ $detailTiket->user->email ?? '-' }}</div>

        <div class="font-semibold">Tanggal Pemesanan</div>
        <div>{{ $detailTiket->created_at->format('d M Y') }}</div>

        <div class="font-semibold">Film</div>
        <div>{{ $detailTiket->film->judul ?? '-' }}</div>

        <div class="font-semibold">Jadwal</div>
        <div>{{ $detailTiket->jadwal->waktu_pemutaran ?? '-' }}</div>

        <div class="font-semibold">Lokasi</div>
        <div>{{ $detailTiket->lokasi->nama_lokasi ?? '-' }}</div>

        <div class="font-semibold">Jumlah Tiket</div>
        <div>{{ $detailTiket->jumlah_tiket }}</div>

        <div class="font-semibold">Harga / Tiket</div>
        <div>Rp {{ number_format($harga, 0, ',', '.') }}</div>

        <div class="font-semibold">Total Harga</div>
        <div class="font-bold">Rp {{ number_format($total, 0, ',', '.') }}</div>

        <div class="font-semibold">Status Tiket</div>
        <div class="font-semibold text-blue-600">
            {{ strtoupper($detailTiket->status_tiket) }}
        </div>

        <div class="font-semibold">Kode Tiket</div>
        <div class="font-mono text-xs">{{ $detailTiket->kode_tiket }}</div>
    </div>

    <div class="mt-6 flex gap-3">
        <a href="{{ route('admin.detail-tiket.index') }}"
           class="flex-1 text-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
            Kembali
        </a>
    </div>
</div>
@endsection
