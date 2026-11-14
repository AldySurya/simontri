<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['nama_pesantren', 'alamat', 'logo', 'telepon', 'tahun_ajaran'];

    public static function current(): self
    {
        return static::firstOrCreate(
            ['id' => 1],
            ['nama_pesantren' => 'Pondok Pesantren']
        );
    }
}
