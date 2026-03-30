<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'admins';
    protected $primaryKey = 'nik'; // Gunakan NIK sebagai primary key
    public $incrementing = false; // Karena NIK bukan auto-increment
    protected $keyType = 'bigInteger'; // Sesuai dengan tipe data di database

    protected $fillable = [
        'nik', 'id', 'teknisi', 'password'
    ];

    protected $hidden = [
        'password',
    ];

    // Gunakan NIK sebagai field untuk login
    public function getAuthIdentifierName()
    {
        return 'nik';
    }
}
