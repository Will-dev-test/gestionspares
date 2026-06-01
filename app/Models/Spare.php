<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Spare extends Model
{
    protected $fillable = [
        'reference',
        'spare_name',
        'category_id',
        'has_serial',
        'unit',
        'description',
        'min_quantity',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'has_serial' => 'boolean',
            'min_quantity' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function stockLines(): HasMany
    {
        return $this->hasMany(Stock::class);
    }

    public function requestItems(): HasMany
    {
        return $this->hasMany(RequestItem::class);
    }

    public function supplies(): HasMany
    {
        return $this->hasMany(Supply::class);
    }
}
