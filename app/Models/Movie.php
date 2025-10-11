<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'director',
        'release_date',
        'description',
        'poster_url',
    ];
     public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}