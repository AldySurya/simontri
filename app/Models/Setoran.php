<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setoran extends Model
{
    protected $fillable = [
        'santri_id', 'tanggal', 'juz', 'surat', 'ayat_mulai',
        'ayat_selesai', 'jenis', 'status', 'penyimak', 'catatan',
    ];

    protected $casts = ['tanggal' => 'date'];

    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }
}
