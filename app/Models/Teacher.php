<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Teacher extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'nip',
        'position',
        'picture_url',
        'status',
        'is_walas',
    ];

    protected $casts = [
        'status' => 'string',
        'is_walas' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'class_id');
    }

    public function lessonSchedules()
    {
        return $this->hasMany(LessonSchedule::class);
    }
}
