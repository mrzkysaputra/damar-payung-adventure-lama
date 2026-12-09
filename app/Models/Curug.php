<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Curug extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'facilities', 'ticket_price', 'is_active'];

    protected function casts(): array
    {
        return ['ticket_price' => 'decimal:2', 'is_active' => 'boolean'];
    }

    public function quotas(): HasMany
    {
        return $this->hasMany(VisitQuota::class);
    }

    public function photos(): MorphMany
    {
        return $this->morphMany(Photo::class, 'photoable');
    }

    public function ticketOrders(): BelongsToMany
    {
        return $this->belongsToMany(TicketOrder::class, 'ticket_order_curug');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
