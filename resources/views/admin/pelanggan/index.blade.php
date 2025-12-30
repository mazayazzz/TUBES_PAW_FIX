@extends('layout')

@section('title', 'Daftar Pelanggan')
@section('header-title', 'Daftar Pelanggan')

@section('content')
<div class="w-full max-w-4xl bg-white p-6 rounded-lg shadow-lg mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-xl font-bold">Daftar Pelanggan</h1>
    </div>

    <div class="overflow-x-auto">
        <table class="table-auto w-full border border-gray-200 rounded-lg">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 border text-left">Nama</th>
                    <th class="px-4 py-2 border text-left">Email</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customers as $c)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 border">{{ $c->name }}</td>
                        <td class="px-4 py-2 border">{{ $c->email }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center px-4 py-6 border text-gray-500">
                            Belum ada data pelanggan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
