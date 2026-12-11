<?php

namespace App\Models;

use App\User;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    const GENDERS = Teacher::GENDERS;

    protected $fillable = [
        'user_id', 'guardian_id', 'grade_id', 'classroom_id', 'section_id',
        'gender', 'birth_date', 'national_id', 'admission_date', 'address',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'admission_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function guardian()
    {
        return $this->belongsTo(Guardian::class);
    }

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function getGenderNameAttribute()
    {
        return self::GENDERS[$this->gender] ?? $this->gender;
    }

    public function getAgeAttribute()
    {
        return optional($this->birth_date)->age;
    }
}
