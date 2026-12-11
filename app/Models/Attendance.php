<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    const STATUSES = [
        'present' => 'حاضر',
        'absent' => 'غائب',
        'late' => 'متأخر',
        'excused' => 'غياب بعذر',
    ];

    // bootstrap colour per status
    const COLORS = [
        'present' => 'success',
        'absent' => 'danger',
        'late' => 'warning',
        'excused' => 'info',
    ];

    protected $fillable = ['student_id', 'section_id', 'date', 'status', 'note', 'recorded_by'];

    protected $casts = [
        'date' => 'date',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function getStatusNameAttribute()
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getColorAttribute()
    {
        return self::COLORS[$this->status] ?? 'secondary';
    }

    /**
     * Counts per status for a set of records, plus attendance rate
     * (present + late out of all recorded days).
     */
    public static function summarize($records)
    {
        $counts = array_fill_keys(array_keys(self::STATUSES), 0);
        foreach ($records as $record) {
            $counts[$record->status]++;
        }

        $total = array_sum($counts);
        $counts['total'] = $total;
        $counts['rate'] = $total ? (int) round(($counts['present'] + $counts['late']) / $total * 100) : null;

        return $counts;
    }
}
