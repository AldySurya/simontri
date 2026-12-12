<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Hafalan extends Model
{
    protected $fillable = [
        'santri_id',
        'tanggal',
        'nama_kitab',
        'jumlah_hafalan_baru',
        'keterangan_hafalan_baru',
        'penerima_setoran',
        'satuan',
        'kategori',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public const KATEGORI = ['hifzil_kutub', 'tahfidz_quran'];

    public const SATUAN = ['per_bab', 'per_baris'];

    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class);
    }
}
