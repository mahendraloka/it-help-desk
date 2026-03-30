<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Ticket;
use Barryvdh\DomPDF\Facade\Pdf;

class CetakLaporanController extends Controller
{
    public function index(Request $request)
    {
        return view('cetak-laporan.index');
    }

    public function preview(Request $request)
    {
        $tickets = Ticket::with('admin') // Tambahkan eager loading
            ->when($request->start_date && $request->end_date, function ($q) use ($request) {
                $q->whereBetween('created_at', [$request->start_date, $request->end_date]);
            })
            ->when($request->grup, function ($q) use ($request) {
                $q->where('grup', $request->grup);
            })
            ->get();

        $grup = $request->grup;
        $start_date = $request->start_date;
        $end_date = $request->end_date;

        $pdf = Pdf::loadView('cetak-laporan.pdf', compact('tickets', 'grup', 'start_date', 'end_date'));
        return $pdf->stream('laporan-preview.pdf');
    }

    public function download(Request $request)
    {
        $tickets = Ticket::with('admin')
            ->when($request->start_date && $request->end_date, function ($q) use ($request) {
                $q->whereBetween('created_at', [$request->start_date, $request->end_date]);
            })
            ->when($request->grup, function ($q) use ($request) {
                $q->where('grup', $request->grup);
            })
            ->get();
    
        $grup = $request->grup ?? 'Semua Grup';
        $start_date = $request->start_date;
        $end_date = $request->end_date;
    
        $pdf = Pdf::loadView('cetak-laporan.pdf', compact('tickets', 'grup', 'start_date', 'end_date'));
    
        $today = Carbon::now()->format('Y-m-d');
        $namaGrup = str_replace(' ', '_', $grup); // Jika nama grup mengandung spasi
        $fileName = "Data Laporan Service Desk $grup - $today.pdf";
    
        return $pdf->download($fileName);
    }
}
