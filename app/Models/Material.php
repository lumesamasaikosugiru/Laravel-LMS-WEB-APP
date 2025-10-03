<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $fillable = [
        "class_room_id",
        "title",
        "type",
        "content_url",

    ];
}
