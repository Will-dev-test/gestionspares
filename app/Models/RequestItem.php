<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RequestItem extends Model
{
    protected $fillable = [
        'request_id',
        'spare_id',
        'quantity_requested',
        'quantity_approved',
        'quantity_dispatched',
        'quantity_received',
        'received_at',
    ];

    protected function casts(): array
    {
        return [
            'quantity_requested' => 'integer',
            'quantity_approved' => 'integer',
            'quantity_dispatched' => 'integer',
            'quantity_received' => 'integer',
            'received_at' => 'datetime',
        ];
    }

    public function request(): BelongsTo
    {
        return $this->belongsTo(SpareRequest::class, 'request_id');
    }

    public function spare(): BelongsTo
    {
        return $this->belongsTo(Spare::class);
    }
}
