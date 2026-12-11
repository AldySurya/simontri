<?php

namespace App\Models;

use Database\Factories\SuratIzinFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuratIzin extends Model
{
    /** @use HasFactory<SuratIzinFactory> */
    use HasFactory;

    public const STATUSES = ['menunggu', 'disetujui', 'ditolak', 'selesai'];

    protected $fillable = [
        'santri_id',
        'reviewed_by',
        'nama_pemohon',
        'no_hp_pemohon',
        'waktu_keluar',
        'waktu_kembali',
        'tujuan',
        'alasan',
        'nama_penjemput',
        'no_hp_penjemput',
        'status',
        'dilihat_pada',
        'catatan_admin',
        'ditinjau_pada',
        'selesai_pada',
    ];

    protected function casts(): array
    {
        return [
            'waktu_keluar' => 'datetime',
            'waktu_kembali' => 'datetime',
            'dilihat_pada' => 'datetime',
            'ditinjau_pada' => 'datetime',
            'selesai_pada' => 'datetime',
        ];
    }

    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'reviewed_by');
    }
}
