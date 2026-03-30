<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    // 👉 Tambahkan ini:
    protected $primaryKey = 'nik';
    public $incrementing = false;
    protected $keyType = 'string'; // atau 'int' jika NIK kamu angka saja

    protected $fillable = [
        'nama',
        'grup',
        'email',
        'nomor',
        'password',
        'nik',
    ];
    
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function tickets()
    {
    return $this->hasMany(Ticket::class);
    }
}
