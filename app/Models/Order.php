<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id','customer_phone','customer_name',
        'message_sid','raw_text','ai_payload','status',
    ];

    protected $casts = [
        'ai_payload' => 'array',
        'status'     => OrderStatus::class, // 👈 cast all’enum
    ];

    /* ── Relazioni ────────────────────────────────────────────────────────── */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /* ── Helper comodi ────────────────────────────────────────────────────── */
    public function mark(OrderStatus $to): void
    {
        $this->status = $to;
        $this->save();
    }
}
