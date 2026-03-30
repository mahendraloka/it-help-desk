<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Session;
use App\Models\User;
use League\Csv\Reader;
use League\Csv\Statement;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function verifikasiNIK(Request $request): RedirectResponse
    {
        $request->validate([
            'nik' => 'required|string|max:10'
        ]);

        $user = User::where('nik', $request->nik)->first();

        if ($user) {
            Session::put('verified_nik', $user->nik);
            return redirect()->route('buatlaporan')->with('success', 'Verifikasi berhasil, silakan buat laporan.');
        }

        return back()->withInput()->with('error', 'NIK tidak ditemukan, silakan coba lagi.');
    }

    public function getUserByVerifiedNik()
    {
        $nik = Session::get('verified_nik');

        if (!$nik) {
            return response()->json(['error' => 'NIK belum diverifikasi'], 400);
        }

        $user = User::where('nik', $nik)->first();

        if (!$user) {
            return response()->json(['error' => 'User tidak ditemukan'], 404);
        }

        return response()->json([
            'nama_lengkap' => $user->nama
        ]);
    }

    public function buatLaporan()
    {
        $nik = Session::get('verified_nik');
        $user = User::where('nik', $nik)->first();

        return view('buatlaporan', compact('user'));
    }

    public function manageUser()
    {
        $users = User::all();
        return view('manageuser', compact('users'));
    }

    public function manageAdmin()
    {
        $admins = \App\Models\Admin::all();
        return view('manageadmin', compact('admins'));
    }

    public function create()
    {
        return view('tambahuser');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|string|max:10|unique:users,nik',
            'nama' => 'required|string|max:255',
            'grup' => 'required|string'
        ]);

        User::create([
            'nik' => $request->nik,
            'nama' => $request->nama,
            'grup' => $request->grup
        ]);

        return redirect()->route('manageuser')->with('success', 'User berhasil ditambahkan.');
    }

    public function destroy($nik)
    {
        $user = User::where('nik', $nik)->firstOrFail();
        $user->delete();

        return redirect()->route('manageuser')->with('success', 'User berhasil dihapus.');
    }

    public function createAdmin()
    {
        return view('tambahadmin');
    }

    public function storeAdmin(Request $request)
    {
        $request->validate([
            'nik' => 'required|numeric|digits:6|unique:admins,nik',
            'teknisi' => 'required|string|max:255',
            'password' => 'required|string|min:6',
        ]);

        \App\Models\Admin::create([
            'nik' => $request->nik,
            'teknisi' => $request->teknisi,
            'password' => bcrypt($request->password),
        ]);

        return redirect()->route('manageadmin')->with('success', 'Admin berhasil ditambahkan.');
    }

    public function destroyAdmin($nik)
    {
        $admin = \App\Models\Admin::where('nik', $nik)->firstOrFail();
        $admin->delete();

        return redirect()->route('manageadmin')->with('success', 'Admin berhasil dihapus.');
    }

    // ✅ Form Import User CSV
    public function showImportForm()
    {
        return view('importuser'); // Buat blade ini
    }

    // ✅ Proses Import CSV
    public function importFromCSV(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|mimes:csv,txt'
        ]);

        $csv = Reader::createFromPath($request->file('csv_file')->getRealPath(), 'r');
        $csv->setHeaderOffset(0); // header: nik,nama,grup

        $records = Statement::create()->process($csv);

        $added = 0;
        foreach ($records as $record) {
            $validator = Validator::make($record, [
                'nik' => 'required|string|max:10|unique:users,nik',
                'nama' => 'required|string|max:255',
                'grup' => 'required|string|max:100'
            ]);

            if ($validator->fails()) continue;

            User::create([
                'nik' => $record['nik'],
                'nama' => $record['nama'],
                'grup' => $record['grup']
            ]);
            $added++;
        }

        return redirect()->route('manageuser')->with('success', "$added user berhasil diimport.");
    }
}
