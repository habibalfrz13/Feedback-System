<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Suggestion extends Model
{
    protected $fillable = [
        'kode_saran',
        'kategori',
        'unit_bagian',
        'kepentingan',
        'isi_saran',
    ];

    public static function generateKode()
    {
        $prefix = 'AND-SRN-';
        $date = now()->format('Ymd');

        $random = rand(1000, 9999);
        $counter = str_pad(self::count() + 1, 4, '0', STR_PAD_LEFT);

        return $prefix . $date . '-' . $random . '-' . $counter;
    }
}
