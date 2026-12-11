<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggaran extends Model
{
    protected $fillable = ['santri_id', 'tanggal', 'jenis_pelanggaran', 'tingkat', 'poin', 'keterangan', 'tindak_lanjut', 'dilaporkan_oleh'];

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
