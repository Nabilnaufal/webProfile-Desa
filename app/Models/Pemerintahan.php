<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemerintahan extends Model
{
    protected $guarded = [];

    public static function getSorted()
    {
        $hierarchy = [
            'kepala desa',
            'sekretaris desa',
            'kaur keuangan',
            'kaur umum dan perencanaan',
            'kasi pemerintahan',
            'kasi kesejahteraan dan pelayanan',
            'kepala dusun',
        ];

        return static::all()->sortBy(function ($item) use ($hierarchy) {
            $index = array_search(strtolower(trim($item->jabatan)), $hierarchy);
            return $index !== false ? $index : 999;
        });
    }
}
