<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Chat extends Model
{
    protected $fillable = [
        'complaint_id',
        'sender_type',
        'message',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    /**
     * Relasi ke complaint
     */
    public function complaint()
    {
        return $this->belongsTo(Complaint::class, 'complaint_id');
    }

    /**
     * Helper buat ngecek sender
     */
    public function isAdmin(): bool
    {
        return $this->sender_type === 'admin';
    }

    public function isPatient(): bool
    {
        return $this->sender_type === 'patient';
    }
    
}
