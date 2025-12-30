@extends('customer-layout')

@section('title', 'Tiket Saya')

@section('contentcustomer')
<div class="container mx-auto mt-10 px-4">
    <h1 class="text-3xl font-semibold text-white mb-6">Tiket Saya</h1>

    @if($tickets->isEmpty())
        <div class="bg-white p-6 rounded-lg shadow">
            <p class="text-gray-700">Belum ada tiket yang dipesan.</p>
        </div>
    @else
        <div class="grid md:grid-cols-2 gap-4">
            @foreach($tickets as $t)
                <div class="bg-white rounded-lg shadow p-4">
                    <div class="flex gap-4">
                        <img
                            src="{{ $t->film?->poster ? asset($t->film->poster) : asset('images/default.jpg') }}"
                            class="w-24 h-32 object-cover rounded"
                            alt="poster"
                        >
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-gray-800">
                                {{ $t->film->judul ?? '-' }}
                            </h3>

                            <p class="text-sm text-gray-600 mt-1">
                                Jadwal: <b>{{ $t->jadwal->waktu_pemutaran ?? '-' }}</b>
                            </p>
                            <p class="text-sm text-gray-600">
                                Lokasi: <b>{{ $t->lokasi->nama_lokasi ?? '-' }}</b>
                            </p>
                            <p class="text-sm text-gray-600">
                                Jumlah: <b>{{ $t->jumlah_tiket }}</b>
                            </p>

                            <p class="text-xs text-gray-500 mt-2">
                                Dipesan: {{ $t->created_at?->format('d M Y H:i') }}
                            </p>

                            <a href="{{ route('customer.tiket.show', $t->id) }}"
                            class="inline-block mt-3 px-3 py-2 bg-[#CFAB7A] text-black rounded hover:bg-[#b89461]">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
