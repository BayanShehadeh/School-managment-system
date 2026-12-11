<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * صف دراسي داخل مرحلة (الصف الأول، الثاني...)
 */
class Classroom extends Model
{
    protected $fillable = ['name', 'grade_id'];

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function fees()
    {
        return $this->hasMany(Fee::class);
    }

    public function students()
    {
        return $this->hasMany(Student::class);
    }

    public function sections()
    {
        return $this->hasMany(Section::class);
    }
}
