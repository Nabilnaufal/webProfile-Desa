<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnggotaUnitDesa extends Model
{
    protected $table = 'anggota_unit_desas';

    protected $fillable = [
        'unit_desa_id',
        'nama',
        'jabatan',
        'foto',
        'urutan',
        'status',
    ];

    public function unitDesa()
    {
        return $this->belongsTo(UnitDesa::class);
    }
}
