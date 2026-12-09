<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = [
        'ticket_order_id', 'user_id', 'attraction_package_id', 'curug_id',
        'transaction_date', 'visitor_count', 'transaction_value', 'type',
    ];

    protected function casts(): array
    {
        return [
            'transaction_date' => 'date',
            'transaction_value' => 'decimal:2',
        ];
    }

    public function attractionPackage(): BelongsTo
    {
        return $this->belongsTo(AttractionPackage::class);
    }

    public function curug(): BelongsTo
    {
        return $this->belongsTo(Curug::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function ticketOrder(): BelongsTo
    {
        return $this->belongsTo(TicketOrder::class);
    }

    public function isLoket(): bool
    {
        return $this->type === 'loket';
    }
}
