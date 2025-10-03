<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassRoom extends Model
{
    protected $fillable = [
        "school_id",
        "teacher_id",
        "name",
        "description",

    ];
}
