<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $table = 'pendaftarans';

    protected $fillable = [
        'nama',
        'nama_orangtua',
        'no_hp',
        'tanggal_lahir',
        'jarak_rumah',
        'tanggal_pendaftaran',
        'skor_akhir',
        'status'
    ];
}