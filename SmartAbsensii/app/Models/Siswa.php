<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Kelas;
use App\Models\Absensi;
use App\Models\Poin;

class Siswa extends Model // 🔥 huruf besar
{
    protected $table = 'siswa'; // 🔥 WAJIB

    protected $fillable = [
        'nama',
        'nis',
        'kelas_id',
        'foto',
        'qr_code'
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function absensi()
    {
        return $this->hasMany(Absensi::class);
    }

    public function poin()
    {
        return $this->hasOne(Poin::class);
    }
}