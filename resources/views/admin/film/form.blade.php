@extends('layout')

@section('title', 'Tambah / Edit Film')

@section('content')
    <div class="max-w-lg mx-auto bg-white p-6 shadow rounded">
        <h1 class="text-2xl font-bold mb-4 text-center">{{ isset($film) ? 'Edit Film' : 'Tambah Film' }}</h1>

        <form action="{{ isset($film) ? route('admin.film.update', $film->id_film) : route('admin.film.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @if(isset($film))
                @method('PUT')
            @endif

            <!-- Judul Film -->
            <div>
                <label for="judul" class="block font-medium mb-1">Judul</label>
                <input 
                    type="text" 
                    name="judul" 
                    id="judul" 
                    class="border rounded px-3 py-2 w-full"
                    value="{{ old('judul', $film->judul ?? '') }}" 
                    required
                >
                @error('judul')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <!-- Durasi Film -->
            <div>
                <label for="durasi" class="block font-medium mb-1">Durasi</label>
                <input 
                    type="number" 
                    name="durasi" 
                    id="durasi" 
                    class="border rounded px-3 py-2 w-full"
                    value="{{ old('durasi', $film->durasi ?? '') }}" 
                    required
                >
                @error('durasi')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <!-- Genre -->
            <div>
                <label for="genre" class="block font-medium mb-1">Genre</label>
                <input 
                    type="text" 
                    name="genre" 
                    id="genre" 
                    class="border rounded px-3 py-2 w-full"
                    value="{{ old('genre', $film->genre ?? '') }}" 
                    required
                >
                @error('genre')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <!-- Rating -->
            <div>
                <label for="rating" class="block font-medium mb-1">Rating</label>
                <input 
                    type="number" 
                    name="rating" 
                    id="rating" 
                    step="0.1"
                    min="0"
                    max="10"
                    class="border rounded px-3 py-2 w-full"
                    value="{{ old('rating', $film->rating ?? '') }}" 
                    required
                >
                @error('rating')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <!-- Poster -->
            <div>
                <label for="poster" class="block font-medium mb-1">Poster</label>
                <input 
                    type="file" 
                    name="poster" 
                    id="poster" 
                    class="border rounded px-3 py-2 w-full"
                    accept="image/*"
                >
                @isset($film)
                    <img src="{{ asset('images/' . $film->poster) }}" alt="Poster Film" width="100">
                @endisset
            </div>

            <!-- Link Trailer -->
            <div>
                <label for="trailer_link" class="block font-medium mb-1">Link Trailer</label>
                <input 
                    type="url" 
                    name="trailer_link" 
                    id="trailer_link" 
                    class="border rounded px-3 py-2 w-full"
                    value="{{ old('trailer_link', $film->trailer_link ?? '') }}"
                >
            </div>

            <div>
                <label for="harga_tiket" class="block font-medium mb-1">Harga Tiket</label>
                <input 
                    type="number" 
                    name="harga_tiket" 
                    id="harga_tiket" 
                    class="border rounded px-3 py-2 w-full"
                    value="{{ old('harga_tiket', $film->harga_tiket ?? '') }}" 
                    required
                >
                @error('harga_tiket')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

                    <!-- Status Film -->
<div>
    <label for="status" class="block font-medium mb-1">Status Film</label>
    <select
        name="status"
        id="status"
        class="border rounded px-3 py-2 w-full"
        required
    >
        <option value="lagi_tayang"
            {{ old('status', $film->status ?? '') === 'lagi_tayang' ? 'selected' : '' }}>
            Lagi Tayang
        </option>

        <option value="akan_tayang"
            {{ old('status', $film->status ?? '') === 'akan_tayang' ? 'selected' : '' }}>
            Akan Tayang
        </option>
    </select>

    @error('status')
        <span class="text-red-500 text-sm">{{ $message }}</span>
    @enderror
</div>
            <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                {{ isset($film) ? 'Update Film' : 'Tambah Film' }}
            </button>
        </form>
    </div>
@endsection
