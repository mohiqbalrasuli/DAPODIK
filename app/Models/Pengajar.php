<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengajar extends Model
{
    protected $table = 'pengajars';

    protected $fillable = [
        'nama_pengajar',
        'mata_pelajaran',
        'alamat',
        'jenis_kelamin',
        'tanggal_lahir',
        'madrasah_id',
    ];
    public function madrasah()
    {
        return $this->belongsTo(Madrasah::class);
    }
}
