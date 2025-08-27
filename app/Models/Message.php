<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * direction: in|out
 * channel: whatsapp|sms|email|...
 */
class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id','direction','channel','provider_message_id',
        'from','to','body','payload','status',
    ];

    protected $casts = [
        'payload' => 'array',
    ];

    /* ── Relazioni ────────────────────────────────────────────────────────── */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /* ── Scopes comodi ───────────────────────────────────────────────────── */
    public function scopeInbound($q)  { return $q->where('direction','in'); }
    public function scopeOutbound($q) { return $q->where('direction','out'); }
    public function scopeWhatsApp($q) { return $q->where('channel','whatsapp'); }
}
