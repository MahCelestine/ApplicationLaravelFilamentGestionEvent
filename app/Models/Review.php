<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'event_id',
        'email',
        'user_name',
        'comment',
        'rating',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
