<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VisitQuota extends Model
{
    protected $fillable = ['curug_id', 'date', 'max_quota', 'used'];

    protected function casts(): array
    {
        return ['date' => 'date'];
    }

    public function curug(): BelongsTo
    {
        return $this->belongsTo(Curug::class);
    }

    /** Sisa kuota = kuota maksimum - yang sudah terpakai. */
    protected function remaining(): Attribute
    {
        return Attribute::get(fn () => max(0, $this->max_quota - $this->used));
    }
}
