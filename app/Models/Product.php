<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * companies: array di company_id (JSON)
 */
class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name','sku','unit','price','companies',
    ];

    protected $casts = [
        'price'     => 'decimal:2',
        'companies' => 'array',
    ];

    /* ── Helper/Scope per filtrare per company ───────────────────────────── */
    public function scopeForCompany($q, int $companyId)
    {
        return $q->whereJsonContains('companies', (string)$companyId);
    }

    public function belongsToCompany(Company $company): bool
    {
        $ids = $this->companies ?? [];
        return in_array((int)$company->id, array_map('intval', $ids), true);
    }
}
