@extends('layout')

@section('title', 'Daftar Detail Tiket')
@section('header-title', 'Detail Tiket Pelanggan')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-lg">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold">Daftar Detail Tiket</h1>
            <p class="text-sm text-gray-500">Kelola transaksi tiket pelanggan</p>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 rounded bg-green-100 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-4 py-2 text-left">ID</th>
                    <th class="border px-4 py-2 text-left">Nama Pemesan</th>
                    <th class="border px-4 py-2 text-left">Film</th>
                    <th class="border px-4 py-2 text-left">Lokasi</th>
                    <th class="border px-4 py-2 text-left">Jumlah Tiket</th>
                    <th class="border px-4 py-2 text-left">Total</th>
                    <th class="border px-4 py-2 text-left">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
                @forelse($detailTikets as $tiket)
                    @php
                        $harga = $tiket->jadwal?->film?->harga_tiket ?? 0;
                        $total = $harga * ($tiket->jumlah_tiket ?? 0);
                    @endphp

                    <tr class="hover:bg-gray-50">
                        <td class="border px-4 py-2">{{ $tiket->id_detail_tiket ?? $tiket->id }}</td>
                        <td class="border px-4 py-2">{{ $tiket->user->name ?? '-' }}</td>
                        <td class="border px-4 py-2">{{ $tiket->jadwal->film->judul ?? '-' }}</td>
                        <td class="border px-4 py-2">{{ $tiket->lokasi->nama_lokasi ?? '-' }}</td>
                        <td class="border px-4 py-2">{{ $tiket->jumlah_tiket }}</td>
                        <td class="border px-4 py-2">Rp {{ number_format($total, 0, ',', '.') }}</td>

                        <td class="border px-4 py-2 whitespace-nowrap space-x-3">
                            <a href="{{ route('admin.detail-tiket.show', $tiket->id_pemesanan ?? $tiket->id) }}"
                               class="text-blue-600 hover:underline">Detail</a>

                            <a href="{{ route('admin.detail-tiket.edit', $tiket->id_pemesanan ?? $tiket->id) }}"
                               class="text-green-600 hover:underline">Edit</a>

                            <form action="{{ route('admin.detail-tiket.destroy', $tiket->id_pemesanan ?? $tiket->id) }}"
                                  method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="text-red-600 hover:underline"
                                        onclick="return confirm('Hapus data ini?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="border px-4 py-4 text-center text-gray-500">
                            Tidak ada data detail tiket.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>
@endsection
