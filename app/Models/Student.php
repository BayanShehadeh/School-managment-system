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

    public function charges()
    {
        return $this->hasMany(StudentFee::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Adds total_fees and total_paid columns to the query.
     */
    public function scopeWithBalance($query)
    {
        if (is_null($query->getQuery()->columns)) {
            $query->select('students.*');
        }

        return $query
            ->selectSub(StudentFee::selectRaw('coalesce(sum(amount), 0)')->whereColumn('student_id', 'students.id'), 'total_fees')
            ->selectSub(Payment::selectRaw('coalesce(sum(amount), 0)')->whereColumn('student_id', 'students.id'), 'total_paid');
    }

    public function getBalanceAttribute()
    {
        $fees = $this->total_fees ?? $this->charges()->sum('amount');
        $paid = $this->total_paid ?? $this->payments()->sum('amount');

        return round((float) $fees - (float) $paid, 2);
    }

    /**
     * Charge this year's fees that target the student's grade/classroom and are not charged yet.
     */
    public function applyMatchingFees()
    {
        Fee::where('academic_year', Fee::currentAcademicYear())
            ->where('grade_id', $this->grade_id)
            ->where(function ($q) {
                $q->whereNull('classroom_id')->orWhere('classroom_id', $this->classroom_id);
            })
            ->whereDoesntHave('charges', function ($q) {
                $q->where('student_id', $this->id);
            })
            ->get()
            ->each(function ($fee) {
                $this->charges()->create(['fee_id' => $fee->id, 'amount' => $fee->amount]);
            });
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
