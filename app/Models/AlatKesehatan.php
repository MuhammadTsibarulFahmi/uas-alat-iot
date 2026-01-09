<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlatKesehatan extends Model
{
    use HasFactory;

    protected $table = 'alat_kesehatans';

    protected $fillable = [
        'kode_alat',
        'nama_alat',
        'jenis_alat',
        'lokasi',
        'kondisi',
        'tanggal_kalibrasi'
    ];
}
