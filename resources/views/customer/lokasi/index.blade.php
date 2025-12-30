@extends('customer-layout')

@section('customertitle', 'Lokasi | My Cinema App')

@section('contentcustomer')
    <div class="container mx-auto mt-12">
        <h2 class="text-3xl font-semibold mb-8 text-center text-[#CFAB7A]">Lokasi Bioskop</h2>

        <!-- Lokasi Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($lokasi as $l)
                <div class="bg-white p-6 rounded-lg shadow-lg transition-transform transform hover:scale-105 hover:shadow-xl">
                    <h3 class="text-xl font-semibold text-center text-[#9f874d] mb-4">{{ $l->nama_lokasi }}</h3>
                    <p class="text-center text-lg">Kapasitas: <span class="font-bold text-[#9f874d]">{{ $l->kapasitas }}</span></p>
                </div>
            @endforeach
        </div>
    </div>
@endsection

<style>
    /* Desain global untuk latar belakang dan font */
    body {
        background-color: #9f0a34; /* Warna latar belakang merah gelap */
        font-family: Arial, sans-serif;
    }

    /* Penataan card lokasi */
    .grid {
        display: grid;
        grid-template-columns: repeat(1, 1fr);
        gap: 20px;
    }

    .grid .bg-white {
        background-color: #9f874d;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease-in-out, box-shadow 0.3s ease;
    }

    .grid .bg-white:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }

    .text-center {
        text-align: center;
    }

    /* Styling judul dan teks */
    h2 {
        color: #CFAB7A;
    }

    .font-semibold {
        font-weight: 600;
    }

    .text-[#CFAB7A] {
        color: #CFAB7A;
    }

    .text-[#9f874d] {
        color: #9f874d;
    }

    /* Untuk responsiveness */
    @media (max-width: 768px) {
        .grid {
            grid-template-columns: repeat(1, 1fr);
        }
    }

    @media (min-width: 768px) and (max-width: 1024px) {
        .grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (min-width: 1024px) {
        .grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }
</style>
