<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Madrasah extends Model
{
    protected $table = 'madrasahs';

    protected $fillable = [
        'nama_madrasah',
        'alamat',
        'nama_kepala',
    ];

    public function pengajar()
    {
        return $this->hasMany(Pengajar::class);
    }
    public function murid()
    {
        return $this->hasMany(Murid::class);
    }
}
