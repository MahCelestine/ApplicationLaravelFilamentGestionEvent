<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Invitation extends Model
{
    protected $fillable = [
        'event_id',
        'email',
        'token',    
        'status',
    ];

    protected static function booted()
    {
        static::creating(function ($invitation) {
            $invitation->token = Str::random(64); // Génère un token unique de 64 caractères
        });
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
