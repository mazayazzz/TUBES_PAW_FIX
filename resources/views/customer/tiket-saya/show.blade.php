@extends('customer-layout')

@section('title', 'Detail Tiket')

@section('contentcustomer')
<div class="container mx-auto mt-10 px-4">
    <div class="bg-white rounded-lg shadow p-6 max-w-2xl mx-auto">
        <h1 class="text-2xl font-bold mb-4">Detail Tiket</h1>

        <div class="grid grid-cols-2 gap-3 text-gray-700">
            <div class="font-semibold">Film</div>
            <div>{{ $ticket->film->judul ?? '-' }}</div>

            <div class="font-semibold">Jadwal</div>
            <div>{{ $ticket->jadwal->waktu_pemutaran ?? '-' }}</div>

            <div class="font-semibold">Lokasi</div>
            <div>{{ $ticket->lokasi->nama_lokasi ?? '-' }}</div>

            <div class="font-semibold">Jumlah Tiket</div>
            <div>{{ $ticket->jumlah_tiket }}</div>

            <div class="font-semibold">Harga/Tiket</div>
            <div>Rp {{ number_format($ticket->film->harga_tiket ?? 0, 0, ',', '.') }}</div>

            <div class="font-semibold">Total</div>
            <div class="font-bold">
                Rp {{ number_format($total_harga, 0, ',', '.') }}
            </div>

            <div class="font-semibold">Waktu Pesan</div>
            <div>{{ $ticket->created_at?->format('d M Y H:i') }}</div>
        </div>

        <hr class="my-6">

        <h2 class="text-lg font-bold mb-3 text-center">QR Code Tiket</h2>

        <div class="flex justify-center">
            {!! $qrCode !!}
        </div>

        <p class="text-center mt-2 text-sm text-gray-500">
            Kode Tiket: <b>{{ $ticket->kode_tiket }}</b>
        </p>

        <div class="mt-6 text-center">
            <a href="{{ route('customer.tiket.index') }}"
            class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                Kembali ke Tiket Saya
            </a>
        </div>
    </div>
</div>
@endsection
