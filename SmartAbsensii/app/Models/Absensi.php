<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Siswa;

class Absensi extends Model
{
    // 🔥 SESUAIKAN DENGAN ORACLE (huruf besar)
    protected $table = 'ABSENSI';

    protected $fillable = [
        'siswa_id',
        'tanggal',
        'status',
        'jam_masuk',
        'jam_pulang',
    ];

    // relasi ke siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}