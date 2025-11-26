<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Murid extends Model
{
    protected $table = 'murids';

    protected $fillable = [
        'nama_murid',
        'tanggal_lahir',
        'alamat',
        'jenis_kelamin',
        'kelas',
        'madrasah_id',
    ];

    public function Madrasah()
    {
        return $this-> belongsTo(Madrasah::class);
    }
}
