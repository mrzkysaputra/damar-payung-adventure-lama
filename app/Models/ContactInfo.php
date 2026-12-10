<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactInfo extends Model
{
    use HasFactory;

    protected $fillable = ['whatsapp', 'email', 'address'];

    public function whatsappUrl(?string $message = null): string
    {
        $url = 'https://wa.me/'.$this->whatsapp;

        if ($message !== null && $message !== '') {
            $url .= '?text='.urlencode($message);
        }

        return $url;
    }
}