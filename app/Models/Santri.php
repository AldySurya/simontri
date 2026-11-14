<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Santri extends Model
{
    protected $fillable = [
        'nis', 'nama', 'jenis_kelamin', 'tanggal_lahir', 'alamat',
        'nama_orangtua', 'no_hp_orangtua', 'pekerjaan_orangtua',
        'nama_orangtua_kedua', 'no_hp_orangtua_kedua', 'pekerjaan_orangtua_kedua',
        'kelas', 'kamar',
        'angkatan', 'foto', 'status', 'total_juz',
    ];

    protected $casts = ['tanggal_lahir' => 'date'];

    public function setorans(): HasMany
    {
        return $this->hasMany(Setoran::class)->orderByDesc('tanggal');
    }

    public function prestasis(): HasMany
    {
        return $this->hasMany(Prestasi::class)->orderByDesc('tanggal');
    }

    public function pelanggarans(): HasMany
    {
        return $this->hasMany(Pelanggaran::class)->orderByDesc('tanggal');
    }

    public function kesehatans(): HasMany
    {
        return $this->hasMany(Kesehatan::class)->orderByDesc('tanggal_lapor')->orderByDesc('id');
    }

    public function kesehatanTerakhir(): HasOne
    {
        return $this->hasOne(Kesehatan::class)->ofMany([
            'tanggal_lapor' => 'max',
            'id' => 'max',
        ]);
    }
}
