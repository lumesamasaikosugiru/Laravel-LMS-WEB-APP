<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    protected $fillable = [
        "class_room_id",
        "title",
        "description",
        "deadline",

    ];

    public function classRoom()
    {
        return $this->belongsTo(ClassRoom::class);
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }
}
