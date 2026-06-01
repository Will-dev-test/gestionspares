<?php

namespace App\Models;

use App\Enums\RequestStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SpareRequest extends Model
{
    protected $table = 'requests';

    protected $fillable = [
        'requested_by',
        'site_id',
        'reason',
        'status',
        'reviewed_by',
        'reviewed_at',
        'dispatched_by',
        'dispatched_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'status' => RequestStatus::class,
            'reviewed_at' => 'datetime',
            'dispatched_at' => 'datetime',
        ];
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function dispatcher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dispatched_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(RequestItem::class, 'request_id');
    }

    public function isPendingDispatch(): bool
    {
        return in_array($this->status, [RequestStatus::Approved, RequestStatus::PartiallyApproved], true)
            && $this->dispatched_at === null;
    }

    public function isAwaitingReception(): bool
    {
        return $this->dispatched_at !== null
            && $this->items()->whereNull('received_at')->exists();
    }
}
