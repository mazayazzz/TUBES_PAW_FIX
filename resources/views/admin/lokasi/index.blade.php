@extends('layout')

@section('title', 'Daftar Lokasi')
@section('header-title', 'Daftar Lokasi')

@section('content')
<div class="w-full max-w-4xl bg-white p-6 rounded-lg shadow-lg">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-xl font-bold">Daftar Lokasi</h1>
        <a href="{{ route('admin.lokasi.create') }}"
        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
        Tambah Lokasi
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-200 divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">ID</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Nama Lokasi</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Kapasitas</th>
                    <th class="px-4 py-2 text-center text-sm font-semibold text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($lokasi as $l)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2">{{ $l->id_lokasi }}</td>
                    <td class="px-4 py-2">{{ $l->nama_lokasi }}</td>
                    <td class="px-4 py-2">{{ $l->kapasitas }}</td>
                    <td class="px-4 py-2 text-center">
                        <div class="flex justify-center space-x-4">
                            <!-- Tombol Edit untuk setiap lokasi -->
                            <a href="{{ route('admin.lokasi.edit', $l->id_lokasi) }}" 
                               class="text-blue-600 hover:underline">Edit</a>

                            <!-- Tombol Detail untuk setiap lokasi -->
                            <a href="{{ route('admin.lokasi.show', $l->id_lokasi) }}" 
                               class="text-green-600 hover:underline">Detail</a>

                            <!-- Tombol Hapus untuk setiap lokasi -->
                            <form action="{{ route('admin.lokasi.destroy', $l->id_lokasi) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus lokasi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center px-4 py-2">Belum ada data lokasi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
