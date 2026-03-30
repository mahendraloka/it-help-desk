<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Ticket extends Model
{
    use HasFactory;

    protected $table = 'tickets';

    protected $fillable = [
        'id_user',
        'nik',
        'grup',
        'nama',
        'barang',
        'kendala',
        'tanggal',
        'email',
        'nomor',
        'id_admin',
        'status',
        'invoice_number',
        'analisis',
        'tindakan',
        'rekomendasi',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin');
    }

    protected static function booted()
    {
        static::creating(function ($ticket) {
            // Ambil nomor urut yang terakhir
            $lastTicket = self::orderBy('created_at', 'desc')->first();
            $nomor = $lastTicket ? (intval(explode('/', $lastTicket->invoice_number)[0]) + 1) : 1;
            $nomor = str_pad($nomor, 3, '0', STR_PAD_LEFT); // Format 001, 002, dst.

            // Romawi dan tahun
            $bulanRomawi = [
                1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV',
                5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII',
                9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
            ];

            $tanggal = Carbon::parse($ticket->tanggal);
            $romawi = $bulanRomawi[$tanggal->month];
            $tahun = $tanggal->year;

            // Set nomor invoice
            $ticket->invoice_number = "{$nomor}/TBO-SLO/IT/{$romawi}/{$tahun}";
        });
    }
}
