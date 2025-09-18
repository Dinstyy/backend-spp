<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LessonSchedule extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'class_id',
        'subject_id',
        'teacher_id',
        'room',
        'day',
        'start',
        'end',
    ];

    protected $casts = [
        'day' => 'string',
        'start' => 'datetime:H:i',
        'end' => 'datetime:H:i',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'class_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }
}
