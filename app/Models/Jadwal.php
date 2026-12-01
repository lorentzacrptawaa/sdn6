<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;

    protected $fillable = [
        'jam', 'senin', 'selasa', 'rabu', 'kamis', 'jumat', 'guru_id', 'kelas'
    ];

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }
}
