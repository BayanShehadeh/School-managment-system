<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimetableEntry extends Model
{
    // School week (Friday and Saturday off)
    const DAYS = [0 => 'الأحد', 1 => 'الاثنين', 2 => 'الثلاثاء', 3 => 'الأربعاء', 4 => 'الخميس'];

    protected $fillable = ['section_id', 'day', 'period', 'subject', 'teacher_id'];

    public static function periods()
    {
        return range(1, (int) config('app.periods', 7));
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    /**
     * Entries keyed "day-period" for grid lookups.
     */
    public static function grid($entries)
    {
        return $entries->keyBy(function ($e) {
            return $e->day . '-' . $e->period;
        });
    }
}
