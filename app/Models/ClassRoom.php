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

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function students()
    {
        return $this->belongsToMany(User::class, 'class_room_user', 'class_room_id', 'user_id');
    }

    public function materials()
    {
        return $this->hasMany(Material::class);
    }

    public function studentss()
    {
        return $this->belongsToMany(User::class, 'class_room_user')
            ->withPivot('joined_at')
            ->withTimestamps();
    }

}
