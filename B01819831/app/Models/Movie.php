<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    use HasFactory;
    protected $fillable = [
        'title', 
        'release_year', 
        'summary', 
        'poster_path',
        'director_id' 
    ];

    public function actors()
    {
        return $this->belongsToMany(Actor::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function director()
    {
        return $this->belongsTo(Director::class);
    }
}
