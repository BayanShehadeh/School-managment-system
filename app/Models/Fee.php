<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fee extends Model
{
    const TYPES = [
        'tuition' => 'رسوم دراسية',
        'transport' => 'مواصلات',
        'books' => 'كتب',
        'uniform' => 'زي مدرسي',
        'activities' => 'أنشطة',
        'other' => 'أخرى',
    ];

    protected $fillable = ['name', 'type', 'amount', 'grade_id', 'classroom_id', 'academic_year', 'notes'];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function charges()
    {
        return $this->hasMany(StudentFee::class);
    }

    public function getTypeNameAttribute()
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    /**
     * "Whole grade" or the specific classroom the fee targets.
     */
    public function getTargetNameAttribute()
    {
        return $this->grade->name . ' — ' . ($this->classroom ? $this->classroom->name : 'كل الصفوف');
    }

    /**
     * Students this fee should be charged to right now.
     */
    public function targetStudents()
    {
        return Student::where('grade_id', $this->grade_id)
            ->when($this->classroom_id, function ($q) {
                $q->where('classroom_id', $this->classroom_id);
            });
    }

    /**
     * Charge the fee to every target student not charged yet. Returns how many were added.
     */
    public function applyToStudents()
    {
        $already = $this->charges()->pluck('student_id');
        $missing = $this->targetStudents()->whereNotIn('id', $already)->pluck('id');

        foreach ($missing as $studentId) {
            $this->charges()->create(['student_id' => $studentId, 'amount' => $this->amount]);
        }

        return $missing->count();
    }

    /**
     * Current academic year, e.g. "2025-2026" (the year starts in September).
     */
    public static function currentAcademicYear()
    {
        $start = today()->month >= 9 ? today()->year : today()->year - 1;

        return $start . '-' . ($start + 1);
    }
}
