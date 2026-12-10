<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = ['attraction_package_id', 'status'];

    public function package(): BelongsTo
    {
        return $this->belongsTo(AttractionPackage::class, 'attraction_package_id');
    }
}