<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $with = ["spectacles"];

    public function spectacle()
    {
        return $this->belongsTo(Spectacle::class,"id","spectacle_id");
    }

}
