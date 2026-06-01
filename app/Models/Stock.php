<?php

namespace App\Models;

use App\Enums\StockCondition;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Stock extends Model
{
    protected $table = 'stock';

    protected $fillable = [
        'spare_id',
        'location_id',
        'serial_number',
        'condition',
        'quantity_new',
        'quantity_repaired',
        'quantity_reused',
        'comment',
    ];

    protected function casts(): array
    {
        return [
            'condition' => StockCondition::class,
            'quantity_new' => 'integer',
            'quantity_repaired' => 'integer',
            'quantity_reused' => 'integer',
        ];
    }

    public function spare(): BelongsTo
    {
        return $this->belongsTo(Spare::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }
}
