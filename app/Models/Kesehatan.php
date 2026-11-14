<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kesehatan extends Model
{
    public const STATUSES_REQUIRING_ATTENTION = ['sakit', 'dirawat', 'rawat_jalan'];

    protected $table = 'kesehatans';

    protected $fillable = ['santri_id', 'tanggal_lapor', 'keluhan', 'diagnosa', 'tindakan', 'lokasi', 'status', 'penanggung_jawab'];

    protected $casts = ['tanggal_lapor' => 'date'];

    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }
}
