<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * فصل (شعبة) داخل صف دراسي (أ، ب، ج...)
 */
class Section extends Model
{
    protected $fillable = ['name', 'grade_id', 'classroom_id', 'status'];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function teachers()
    {
        return $this->belongsToMany(Teacher::class);
    }

    public function timetable()
    {
        return $this->hasMany(TimetableEntry::class);
    }

    public function students()
    {
        return $this->hasMany(Student::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
