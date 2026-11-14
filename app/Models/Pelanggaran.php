<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Pelanggaran extends Model
{
    protected $fillable = ['santri_id', 'tanggal', 'jenis_pelanggaran', 'tingkat', 'keterangan', 'tindak_lanjut', 'dilaporkan_oleh'];

    protected $casts = ['tanggal' => 'date'];

    protected function poin(): Attribute
    {
        return Attribute::get(fn (): int => match ($this->tingkat) {
            'ringan' => 1,
            'sedang' => 2,
            'berat' => 3,
            default => 0,
        });
    }

    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }
}
