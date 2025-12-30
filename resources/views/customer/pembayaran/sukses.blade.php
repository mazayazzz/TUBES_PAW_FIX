@extends('customer-layout')

@section('title', 'Pembayaran Berhasil')

@section('contentcustomer')
<div class="min-h-screen flex items-center justify-center p-6">
    <div class="bg-white p-8 rounded-lg shadow-lg max-w-md w-full text-center">
        <h1 class="text-2xl font-bold mb-2">Pembayaran Berhasil</h1>
        <p class="text-gray-600 mb-6">Terima kasih. Tiket Anda sudah tercatat.</p>

        <a href="{{ route('customer.dashboard') }}"
           class="inline-block px-4 py-2 bg-[#CFAB7A] text-white rounded hover:opacity-90">
            Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection
