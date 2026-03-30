<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use Barryvdh\DomPDF\Facade\Pdf;

class PrintLaporanController extends Controller
{
    public function showForm($id)
    {
        $ticket = Ticket::findOrFail($id);
        return view('print.form', compact('ticket'));
    }

    public function preview(Request $request)
    {
        $request->validate([
            'analisis' => 'nullable|string',
            'tindakan' => 'nullable|string',
            'rekomendasi' => 'nullable|string',
            'ticket_id' => 'required|exists:tickets,id',
        ]);

        $ticket = Ticket::findOrFail($request->ticket_id);

        $pdf = Pdf::loadView('print.preview', [
            'ticket' => $ticket,
            'analisis' => $request->analisis,
            'tindakan' => $request->tindakan,
            'rekomendasi' => $request->rekomendasi
        ]);

        return $pdf->stream('Form Hasil Pemeriksaan ['.$ticket->nik ." ". $ticket->nama . " " .$ticket->grup.'].pdf');
    }

    public function download(Request $request)
    {
        $request->validate([
            'analisis' => 'nullable|string',
            'tindakan' => 'nullable|string',
            'rekomendasi' => 'nullable|string',
            'ticket_id' => 'required|exists:tickets,id',
        ]);

        $ticket = Ticket::findOrFail($request->ticket_id);

        $pdf = Pdf::loadView('print.preview', [
            'ticket' => $ticket,
            'analisis' => $request->analisis,
            'tindakan' => $request->tindakan,
            'rekomendasi' => $request->rekomendasi
        ]);

        return $pdf->download('Hasil '. $ticket->nama .'.pdf');
    }
}
