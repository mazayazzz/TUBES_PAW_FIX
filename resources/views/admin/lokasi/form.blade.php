@extends('layout')

@section('title', isset($lokasi) ? 'Edit Lokasi' : 'Tambah Lokasi')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md mx-auto">
    <h1 class="text-2xl font-bold mb-6 text-center">
        {{ isset($lokasi) ? 'Edit Lokasi' : 'Tambah Lokasi' }}
    </h1>

    <form action="{{ isset($lokasi) ? route('admin.lokasi.update', $lokasi->id_lokasi) : route('admin.lokasi.store') }}" method="POST">
        @csrf
        @if(isset($lokasi))
            @method('PUT')
        @endif

        <div class="mb-4">
            <label for="nama_lokasi" class="block mb-2 font-semibold">Nama Lokasi</label>
            <input type="text" name="nama_lokasi" id="nama_lokasi" value="{{ $lokasi->nama_lokasi ?? '' }}" 
                class="border rounded px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <div class="mb-4">
            <label for="kapasitas" class="block mb-2 font-semibold">Kapasitas</label>
            <input type="number" name="kapasitas" id="kapasitas" value="{{ $lokasi->kapasitas ?? '' }}" 
                class="border rounded px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <div class="flex justify-between">
            <a href="{{ route('admin.lokasi.index') }}" class="px-4 py-2 bg-gray-400 text-white rounded hover:bg-gray-500">
                Kembali
            </a>
            <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                {{ isset($lokasi) ? 'Update' : 'Simpan' }}
            </button>
        </div>
    </form>
</div>
@endsection
