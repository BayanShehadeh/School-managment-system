<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    const GENDERS = [
        'male' => 'ذكر',
        'female' => 'أنثى',
    ];

    protected $fillable = ['user_id', 'specialization', 'gender', 'phone', 'joining_date', 'address'];

    protected $casts = [
        'joining_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sections()
    {
        return $this->belongsToMany(Section::class);
    }

    public function timetable()
    {
        return $this->hasMany(TimetableEntry::class);
    }

    public function getGenderNameAttribute()
    {
        return self::GENDERS[$this->gender] ?? $this->gender;
    }
}
