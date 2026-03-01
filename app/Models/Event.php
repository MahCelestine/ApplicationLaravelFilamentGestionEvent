<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    /** @use HasFactory<\Database\Factories\EventFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'description',
        'image',
        'location',
        'start_time',
        'end_time',
        'max_participants',
        'max_plus_ones',
        'is_public',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function guests(): HasMany
    {
        return $this->hasMany(Guest::class);
    }

    public function invitations(): HasMany
    {
        return $this->hasMany(Invitation::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function getRemainingSlotsAttribute(): ?int
{
    $max = $this->max_participants; 

    // Si le champ est vide, nul ou 0, on retourne null (signifie infini)
    if (is_null($max) || $max <= 0) {
        return null; 
    }

    $confirmedCount = $this->guests()
        ->where('status', 'confirmed')
        ->count();

    return $max - $confirmedCount;
}
}
