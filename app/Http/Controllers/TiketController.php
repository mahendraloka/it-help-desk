<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class TiketController extends Controller
{
    /**
     * Menampilkan form pembuatan laporan
     */

     public function index()
     {
         if (!Auth::guard('admin')->check()) {
             return redirect('/login')->withErrors(['login' => 'Silakan login terlebih dahulu.']);
         }
     
         // Urutan status: Belum Diproses, Diterima, Diproses, Selesai
         $tickets = Ticket::orderByRaw("
             FIELD(status, 'Belum Diproses', 'Diterima', 'Diproses', 'Selesai')
         ")->orderByDesc('created_at')->get();
     
         return view('dashboard', compact('tickets'));
     }
     

     
    
    public function create()
    {
        // Cek apakah NIK sudah tersimpan di sesi setelah verifikasi
        if (!Session::has('verified_nik')) {
            return redirect()->route('verifikasi.nik')->with('error', 'Harap verifikasi NIK terlebih dahulu.');
        }

        // Ambil user berdasarkan NIK yang tersimpan di sesi
        $nik = Session::get('verified_nik');
        $user = User::where('nik', $nik)->first();

        // Jika user tidak ditemukan, kembali ke verifikasi
        if (!$user) {
            return redirect()->route('verifikasi.nik')->with('error', 'Data tidak ditemukan. Harap verifikasi kembali.');
        }

        // Kirim data user ke form laporan agar nama otomatis terisi
        return view('buatlaporan', compact('user'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|exists:users,nik', // Pastikan NIK ada di tabel users
            'barang' => 'required',
            'kendala' => 'required',
            'tanggal' => 'required|date',
            'email' => 'required|email',
            'nomor' => 'required',
        ]);
    
        // Cari user berdasarkan NIK
        $user = User::where('nik', $request->nik)->first();
    
        // Simpan tiket dengan id_user dari user yang ditemukan
        Ticket::create([
            'id_user' => $user->id_user,
            'nik' => $request->nik,
            'grup' => $user->grup, // Ambil dari tabel users
            'nama' => $user->nama, // Ambil dari tabel users
            'barang' => $request->barang,
            'kendala' => $request->kendala,
            'tanggal' => $request->tanggal,
            'email' => $request->email,
            'nomor' => $request->nomor,
        ]);
    
        return redirect('/')->with('success', 'Laporan berhasil dikirim!');
    }

    public function cekStatus(Request $request)
    {
        $request->validate([
            'nomor' => 'required|regex:/^\+62\d{9,18}$/'
        ]);

        $nomor = $request->nomor;

        // Cek apakah nomor HP ada di tabel ticket
        $ticket = Ticket::where('nomor', $nomor)->exists();

        if ($ticket) {
            return redirect()->route('daftarlaporan', ['nomor' => $nomor]);
        }

        return back()->with('error', 'Nomor HP tidak ditemukan dalam data tiket.');
    }

    public function daftarLaporan($nomor)
    {
        $tickets = Ticket::with('admin')->where('nomor', $nomor)->get();
        return view('daftarlaporan', compact('tickets'));
    }    

    public function show($id)
    {
        $ticket = Ticket::findOrFail($id);
        return view('detaillaporan', compact('ticket'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string',
            'analisis' => 'nullable|string',
            'tindakan' => 'nullable|string',
            'rekomendasi' => 'nullable|string',
        ]);
    
        $ticket = Ticket::findOrFail($id);
        $ticket->status = $request->status;
        $ticket->analisis = $request->analisis;
        $ticket->tindakan = $request->tindakan;
        $ticket->rekomendasi = $request->rekomendasi;
    
        // Hanya set id_admin jika belum ada teknisi yang menangani
        if (!$ticket->id_admin) { 
            $ticket->id_admin = Auth::id();
        }
    
        $ticket->save();
    
        return redirect()->route('dashboard')->with('success', 'Status tiket berhasil diperbarui.');
    }

    public function fetchTickets()
    {
        $tickets = Ticket::with('admin')
            ->orderByRaw("FIELD(status, 'Belum Diproses', 'Diterima', 'Diproses', 'Selesai')")
            ->orderByDesc('created_at')
            ->get();
    
        return response()->json($tickets);
    }
    

}
