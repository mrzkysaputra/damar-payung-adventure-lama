<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SafetyInfo extends Model
{
    protected $table = 'safety_infos';

    protected $fillable = ['title', 'content', 'type'];
}
