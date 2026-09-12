<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UnitDesa extends Model
{
    protected $fillable = [
        'nama',
        'penanggung_jawab',
        'kategori',
        'kontak',
        'foto',
        'deskripsi',
        'program_kerja',
        'status',
        'urutan',
    ];

    public function anggota(): HasMany
    {
        return $this->hasMany(AnggotaUnitDesa::class);
    }
}
