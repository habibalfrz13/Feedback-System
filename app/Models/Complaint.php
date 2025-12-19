<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Complaint extends Model
{
    use HasFactory;

    protected $table = 'complaints';

    protected $fillable = [
        'kode',
        'masalah',
        'bagian',
        'kronologi',
        'harapan',
        'kontak',
        'status',
        'catatan_admin',
    ];

    protected $casts = [
        'bagian' => 'array',
    ];

    /**
     * Auto-generate kode saat membuat complaint baru
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($complaint) {

            // Generate kode jika belum ada
            if (!$complaint->kode) {
                $complaint->kode = self::generateKode();
            }
        });
    }

    /**
     * Generator kode unik
     */
    public static function generateKode()
    {
        $prefix = 'AND-KLP-';
        $date = now()->format('Ymd');

        // random 4 digit (1000–9999 biar gak ada leading zero aneh)
        $random = rand(1000, 9999);

        // nomor urut harian
        $countToday = self::whereDate('created_at', now()->toDateString())->count() + 1;
        $counter = str_pad($countToday, 4, '0', STR_PAD_LEFT);

        return "{$prefix}{$date}-{$random}-{$counter}";
    }

    public function chats()
    {
        return $this->hasMany(Chat::class, 'complaint_id');
    }
}
