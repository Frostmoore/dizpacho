<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name','vat_number','pec','email','phone','address',
    ];

    /* ── Relazioni ────────────────────────────────────────────────────────── */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Prodotti venduti da questa company (via campo JSON products.companies).
     * Ritorna una query su Product filtrata con JSON_CONTAINS.
     */
    public function productsQuery()
    {
        return Product::query()->whereJsonContains('companies', (string)$this->id);
    }
}
