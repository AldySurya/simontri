<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestasi extends Model
{
    public const TINGKAT_OPTIONS = [
        'kelas' => 'Kelas',
        'pondok_pesantren' => 'Pondok Pesantren',
        'kota' => 'Kota',
        'provinsi' => 'Provinsi',
        'internasional' => 'Internasional',
    ];

    protected $table = 'prestasis';

    protected $fillable = ['santri_id', 'tanggal', 'kategori', 'judul', 'deskripsi', 'tingkat', 'poin'];

    protected $attributes = ['poin' => 0];

    protected $casts = [
        'tanggal' => 'date',
        'poin' => 'integer',
    ];

    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }
}
