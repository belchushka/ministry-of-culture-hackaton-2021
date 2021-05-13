<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;


    public $timestamps = false;

    public function spectacles()
    {
        return $this->belongsToMany(Spectacle::class,"category_spectacle");
    }

    public function users()
    {
        return $this->belongsToMany(User::class,"user_category");
    }



}
