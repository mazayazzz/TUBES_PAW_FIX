@extends('layout')

@section('title', 'Daftar Film')

@section('content')
    <div class="container mx-auto p-6">
        <h1 class="text-2xl font-bold mb-4">Daftar Film</h1>

        <!-- Link untuk menambah film baru -->
        <a href="{{ route('admin.film.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 mb-4 inline-block">Tambah Film</a>

        <!-- Tampilkan film -->
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-200 text-green-800 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="table-auto w-full border border-gray-200 rounded-lg">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 border">ID</th>
                        <th class="px-4 py-2 border">Judul</th>
                        <th class="px-4 py-2 border">Durasi</th>
                        <th class="px-4 py-2 border">Genre</th>
                        <th class="px-4 py-2 border">Rating</th>
                        <th class="px-4 py-2 border">Harga Tiket</th> <!-- Kolom harga tiket -->
                        <th class="px-4 py-2 border">Poster</th>
                        <th class="px-4 py-2 border">Link Trailer</th>
                        <th class="px-4 py-2 border">Status</th>
                        <th class="px-4 py-2 border">Aksi</th>
                    </tr>
                </thead>
                <tbody>
    @foreach($film as $item)
        <tr>
            <td class="px-4 py-2 border">{{ $item->id_film }}</td>

            <td class="px-4 py-2 border font-semibold">
                {{ $item->judul }}
            </td>

            <td class="px-4 py-2 border">
                {{ $item->durasi }} menit
            </td>

            <td class="px-4 py-2 border">
                {{ $item->genre }}
            </td>

            <td class="px-4 py-2 border text-center">
                {{ number_format($item->rating, 1) }}
            </td>

            <td class="px-4 py-2 border">
                Rp {{ number_format($item->harga_tiket, 0, ',', '.') }}
            </td>

            <td class="px-4 py-2 border text-center">
                @if($item->poster)
                    <img src="{{ asset('images/' . $item->poster) }}"
                         alt="Poster"
                         class="mx-auto rounded shadow"
                         width="80">
                @else
                    <span class="text-gray-500 italic">No Poster</span>
                @endif
            </td>

            <td class="px-4 py-2 border text-center">
                @if($item->trailer_link)
                    <a href="{{ $item->trailer_link }}"
                       target="_blank"
                       class="text-blue-600 hover:underline">
                        Lihat Trailer
                    </a>
                @else
                    <span class="text-gray-500 italic">No Trailer</span>
                @endif
            </td>

            {{-- STATUS FILM --}}
            <td class="px-4 py-2 border text-center">
                @if($item->status === 'lagi_tayang')
                    <span class="inline-block px-3 py-1 text-sm font-semibold
                                 text-green-800 bg-green-200 rounded-full">
                        Lagi Tayang
                    </span>
                @elseif($item->status === 'akan_tayang')
                    <span class="inline-block px-3 py-1 text-sm font-semibold
                                 text-yellow-800 bg-yellow-200 rounded-full">
                        Akan Tayang
                    </span>
                @else
                    <span class="text-gray-500 italic">-</span>
                @endif
            </td>

            {{-- AKSI --}}
            <td class="px-4 py-2 border text-center">
                <a href="{{ route('admin.film.edit', $item->id_film) }}"
                   class="text-blue-600 hover:underline mr-2">
                    Edit
                </a>

                <form action="{{ route('admin.film.destroy', $item->id_film) }}"
                      method="POST"
                      class="inline"
                      onsubmit="return confirm('Yakin ingin menghapus film ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:underline">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
    @endforeach
</tbody>

            </table>
        </div>
    </div>
@endsection
