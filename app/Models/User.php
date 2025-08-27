<?php

namespace App\Models;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @property int $id
 * @property UserRole $role
 * @property int|null $company_id
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name','email','password',
        'role','company_id',
    ];

    protected $hidden = [
        'password','remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'role'              => UserRole::class, // cast enum
    ];

    /* ── Relazioni ────────────────────────────────────────────────────────── */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function memories()
    {
        return $this->hasMany(Memory::class);
    }

    /* ── Scopes/Helpers ───────────────────────────────────────────────────── */
    public function scopeOperators($q)  { return $q->where('role', UserRole::operator); }
    public function scopeAdmins($q)     { return $q->whereIn('role', [UserRole::admin, UserRole::superadmin]); }
    public function is(UserRole $r): bool { return $this->role === $r; }
    public function isOperator(): bool    { return $this->is(UserRole::operator); }
    public function isAdmin(): bool       { return in_array($this->role, [UserRole::admin, UserRole::superadmin], true); }
}
