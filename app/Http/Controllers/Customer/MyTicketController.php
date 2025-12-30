<?php
// app/Http/Controllers/Customer/MyTicketController.php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\DetailTiket;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;


class MyTicketController extends Controller
{
    public function index()
    {
        $tickets = DetailTiket::with(['film', 'jadwal', 'lokasi'])
            ->where('id_user', auth()->id())
            ->latest()
            ->get();

        return view('customer.tiket-saya.index', compact('tickets'));
    }

    public function show($id)
    {
        $ticket = DetailTiket::with(['film', 'jadwal', 'lokasi'])
            ->where('id_user', auth()->id()) // penting: biar user tidak bisa buka tiket orang lain
            ->where('id', $id)
            ->firstOrFail();

        $total_harga = ($ticket->film->harga_tiket ?? 0) * $ticket->jumlah_tiket;

    // ✅ QR CODE GENERATOR (Laravel 12 SAFE)
    $renderer = new ImageRenderer(
        new RendererStyle(200),
        new SvgImageBackEnd()
    );

    $writer = new Writer($renderer);
    $qrCode = $writer->writeString(
        $ticket->kode_tiket . '|' . $ticket->id_user
    );

        return view('customer.tiket-saya.show', compact(
            'ticket',
            'total_harga',
            'qrCode'
        ));    
    }
}
