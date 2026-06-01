<?php

namespace App\Models;

use App\Enums\StockCondition;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Supply extends Model
{
    protected $fillable = [
        'spare_id',
        'location_id',
        'source_id',
        'serial_number',
        'condition',
        'quantity_new',
        'quantity_repaired',
        'quantity_reused',
        'supplied_at',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'condition' => StockCondition::class,
            'quantity_new' => 'integer',
            'quantity_repaired' => 'integer',
            'quantity_reused' => 'integer',
            'supplied_at' => 'datetime',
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

    public function source(): BelongsTo
    {
        return $this->belongsTo(Source::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
