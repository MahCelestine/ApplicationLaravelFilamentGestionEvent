<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    /** @use HasFactory<\Database\Factories\GuestFactory> */
    use HasFactory;

    protected $fillable = [
        'event_id',
        'parent_id',
        'first_name',
        'last_name',
        'email',
        'dietary_info',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function parent()
    {
        return $this->belongsTo(Guest::class, 'parent_id');
    }

    public function plusOnes()
    {
        return $this->hasMany(Guest::class, 'parent_id');
    }

    public function isPlusOne(): bool
    {
        return $this->parent_id !== null;
    }
}
