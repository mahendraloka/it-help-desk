<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LandingAdminController extends Controller
{
    public function index(Request $request)
    {
        $startDateInput = $request->input('start_date');
        $endDateInput = $request->input('end_date');

        // Ubah ke format full day (00:00:00 sampai 23:59:59)
        if ($startDateInput && $endDateInput) {
            $startDate = Carbon::parse($startDateInput)->startOfDay();
            $endDate = Carbon::parse($endDateInput)->endOfDay();
        } else {
            $startDate = null;
            $endDate = null;
        }

        // Query dasar
        $baseQuery = Ticket::query();

        if ($startDate && $endDate) {
            $baseQuery->whereBetween('created_at', [$startDate, $endDate]);
        }

        // Statistik laporan
        $jumlahLaporan = (clone $baseQuery)->count();
        $belumDiproses = (clone $baseQuery)->whereNull('status')->count();
        $diterima = (clone $baseQuery)->where('status', 'Diterima')->count();
        $diproses = (clone $baseQuery)->where('status', 'Diproses')->count();
        $selesai = (clone $baseQuery)->where('status', 'Selesai')->count();

        // Statistik berdasarkan grup
        $tribun = (clone $baseQuery)->where('grup', 'Tribun')->count();
        $kompas = (clone $baseQuery)->where('grup', 'Kompas')->count();
        $grid = (clone $baseQuery)->where('grup', 'Grid')->count();

        // Grafik laporan per bulan
        $laporanPerBulanQuery = Ticket::select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as bulan"),
                DB::raw("COUNT(*) as jumlah")
            )
            ->groupBy('bulan')
            ->orderBy('bulan');

        if ($startDate && $endDate) {
            $laporanPerBulanQuery->whereBetween('created_at', [$startDate, $endDate]);
        }

        $laporanPerBulan = $laporanPerBulanQuery->get();

        // Konversi label ke format lebih enak dibaca (misal: Jan 2024)
        $labels = $laporanPerBulan->pluck('bulan')->map(function ($bulan) {
            return Carbon::createFromFormat('Y-m', $bulan)->translatedFormat('M Y');
        });

        $data = $laporanPerBulan->pluck('jumlah');

        return view('landingadmin', [
            'jumlahLaporan' => $jumlahLaporan,
            'belumDiproses' => $belumDiproses,
            'diterima' => $diterima,
            'diproses' => $diproses,
            'selesai' => $selesai,
            'tribun' => $tribun,
            'kompas' => $kompas,
            'grid' => $grid,
            'startDate' => $startDateInput,
            'endDate' => $endDateInput,
            'labels' => $labels,
            'data' => $data
        ]);
    }
    
    public function fetchFullStatistik(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;
    
        $query = Ticket::query();
        if ($startDate) $query->whereDate('created_at', '>=', $startDate);
        if ($endDate) $query->whereDate('created_at', '<=', $endDate);
    
        // Data jumlah laporan per bulan
        $bulanan = (clone $query)
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as bulan, COUNT(*) as total')
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();
    
        return response()->json([
            'jumlahLaporan' => $query->count(),
            'belumDiproses' => (clone $query)->whereNull('status')->count(),
            'diterima'      => (clone $query)->where('status', 'Diterima')->count(),
            'diproses'      => (clone $query)->where('status', 'Diproses')->count(),
            'selesai'       => (clone $query)->where('status', 'Selesai')->count(),
            'tribun'        => (clone $query)->where('grup', 'Tribun')->count(),
            'kompas'        => (clone $query)->where('grup', 'Kompas')->count(),
            'grid'          => (clone $query)->where('grup', 'Grid')->count(),
            'labels'        => $bulanan->pluck('bulan'),
            'data'          => $bulanan->pluck('total'),
        ]);
    }
    

}
