<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    protected $fillable = [
        "class_room_id",
        "tittle",
        "description",
        "deadline",

    ];
}
