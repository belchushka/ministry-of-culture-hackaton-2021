<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Spectacle extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $with = ["images","comments","schedules","categories"];

    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }
    public function ratings()
    {
        return $this->morphMany(Rating::class, 'ratingable');
    }

    public function images()
    {
        return $this->morphMany(Image::class, 'imageable');
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class,"category_spectacle");
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class,"spectacle_id","id");
    }
}
