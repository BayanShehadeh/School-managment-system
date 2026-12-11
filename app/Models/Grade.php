<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * مرحلة دراسية (ابتدائية، متوسطة، ثانوية...)
 */
class Grade extends Model
{
    protected $fillable = ['name', 'notes'];

    public function classrooms()
    {
        return $this->hasMany(Classroom::class);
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
