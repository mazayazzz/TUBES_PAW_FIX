@extends('customer-layout')

@section('title', 'Pembayaran Tiket')

@section('contentcustomer')
<div class="container mx-auto mt-12 pembayaran-page">

    <h2 class="text-2xl font-semibold">Pembayaran</h2>
    <p class="subtitle">Periksa ringkasan pesanan dan lanjutkan pembayaran</p>

    @if ($errors->any())
        <div class="alert alert-error">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mt-2 list-disc ml-6">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="grid-wrap">

        {{-- RINGKASAN PESANAN --}}
        <div class="card">
            <h3 class="card-title">Ringkasan Pesanan</h3>

            <div class="summary">
                <div class="row">
                    <span class="label">Film</span>
                    <span class="value">{{ $pemesanan->jadwal->film->judul ?? '-' }}</span>
                </div>

                <div class="row">
                    <span class="label">Jadwal</span>
                    <span class="value">{{ $pemesanan->jadwal->waktu_pemutaran ?? '-' }}</span>
                </div>

                <div class="row">
                    <span class="label">Lokasi</span>
                    <span class="value">{{ $pemesanan->lokasi->nama_lokasi ?? '-' }}</span>
                </div>

                <div class="row">
                    <span class="label">Jumlah Tiket</span>
                    <span class="value">{{ $pemesanan->jumlah_tiket ?? '-' }}</span>
                </div>

                <div class="row total">
                    <span class="label">Total Bayar</span>
                    <span class="value">
                        Rp {{ number_format($total_harga, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <div class="hint-box">
                <p class="hint-title">Catatan</p>
                <p class="hint-text">
                    Pilih metode pembayaran. Setelah submit, status dapat diproses sebagai <b>pending</b>
                    sampai pembayaran diverifikasi (jika Anda menerapkan verifikasi).
                </p>
            </div>

            <a href="{{ url()->previous() }}" class="btn-secondary">Kembali</a>
        </div>

        {{-- FORM PEMBAYARAN --}}
        <div class="card">
            <h3 class="card-title">Form Pembayaran</h3>

            <form action="{{ route('customer.pembayaran.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <input type="hidden" name="id_detail_tiket" value="{{ $pemesanan->id }}">
                <input type="hidden" name="total_harga" value="{{ $total_harga }}">

                <div class="form-group">
                    <label for="metode">Metode Pembayaran</label>
                    <select name="metode" id="metode" required>
                        <option value="">-- Pilih metode --</option>
                        <option value="transfer">Transfer Bank</option>
                        <option value="ewallet">E-Wallet</option>
                        <option value="qris">QRIS</option>
                        <option value="cash">Bayar di Tempat</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="nama_pembayar">Nama Pembayar</label>
                    <input type="text" name="nama_pembayar" id="nama_pembayar" required
                           value="{{ old('nama_pembayar', auth()->user()->name ?? '') }}">
                </div>

                <div class="form-group">
                    <label for="no_referensi">No. Referensi (opsional)</label>
                    <input type="text" name="no_referensi" id="no_referensi"
                           placeholder="Mis: TRX123456 / ID QRIS / dll"
                           value="{{ old('no_referensi') }}">
                </div>

                <div class="form-group">
                    <label for="bukti">Upload Bukti Pembayaran</label>
                    <input type="file" name="bukti" id="bukti" accept="image/*" required>
                    <small class="help">Format: JPG/PNG.</small>
                </div>

                <button type="submit" class="action-btn">Konfirmasi Pembayaran</button>

                <div class="note">
                    Dengan menekan tombol di atas, Anda menyetujui detail pesanan dan metode pembayaran.
                </div>
            </form>
        </div>

    </div>
</div>
@endsection


<style>
/* Scoped styling, tidak ganggu sidebar/layout */
.pembayaran-page h2 { color: #ffffffff; font-weight: 700; }
.pembayaran-page .subtitle { color: #ffffffff; opacity: .9; margin-top: 6px; }

.pembayaran-page .grid-wrap{
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-top: 18px;
}

.pembayaran-page .card{
    background: #ffffff;
    border-radius: 10px;
    padding: 18px;
    box-shadow: 0 4px 10px rgba(0,0,0,.15);
}

.pembayaran-page .card-title{
    color: #9f874d;
    font-weight: 700;
    margin-bottom: 12px;
}

.pembayaran-page .summary .row{
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid rgba(207,171,122,.35);
}

.pembayaran-page .summary .row.total{
    border-bottom: none;
    padding-top: 14px;
}

.pembayaran-page .summary .label{ color: #9f874d; font-weight: 700; }
.pembayaran-page .summary .value{ color: #222; font-weight: 600; }

.pembayaran-page label{
    font-weight: 700;
    font-size: 1rem;
    color: #9f874d  ;
}

.pembayaran-page input,
.pembayaran-page select{
    border: 1px solid #CFAB7A;
    padding: 10px;
    border-radius: 8px;
    width: 100%;
    margin-top: 6px;
    margin-bottom: 12px;
    font-size: 1rem;
    color: #222;
}

.pembayaran-page .help{
    display:block;
    margin-top:-6px;
    margin-bottom: 10px;
    color:#666;
    font-size:.9rem;
}

.pembayaran-page .action-btn{
    display: inline-block;
    width: auto;
    padding: 10px 18px;
    border-radius: 8px;
    background-color: #CFAB7A;
    color: #111;
    border: 0;
    cursor: pointer;
    transition: background-color .2s ease;
}

.pembayaran-page .action-btn:hover{
    background-color: #b89461;
}

.pembayaran-page .btn-secondary{
    display: inline-block;
    margin-top: 12px;
    padding: 10px 14px;
    background: #9f874d;
    color: #fff;
    border-radius: 8px;
    text-decoration: none;
}

.pembayaran-page .btn-secondary:hover{ background:#b89461; }

.pembayaran-page .hint-box{
    margin-top: 14px;
    padding: 12px;
    border-radius: 8px;
    background: rgba(207,171,122,.12);
    border: 1px solid rgba(207,171,122,.35);
}

.pembayaran-page .hint-title{
    color: #9f874d;
    font-weight: 800;
    margin-bottom: 6px;
}

.pembayaran-page .hint-text{ color:#333; }

.pembayaran-page .note{
    margin-top: 12px;
    color:#555;
    font-size:.95rem;
}

.pembayaran-page .alert{
    margin-top: 14px;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid;
    background: #fff;
}

.pembayaran-page .alert-error{
    border-color: #d9534f;
    color: #d9534f;
}

.pembayaran-page .alert-success{
    border-color: #5cb85c;
    color: #2d7a2d;
}

@media (max-width: 768px){
    .pembayaran-page .grid-wrap{ grid-template-columns: 1fr; }
    .pembayaran-page .action-btn{ width: 100%; }
}
</style>
