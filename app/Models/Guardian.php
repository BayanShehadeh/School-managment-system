<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * ولي أمر. (Named Guardian because "Parent" is a reserved word in PHP.)
 */
class Guardian extends Model
{
    protected $fillable = ['user_id', 'phone', 'national_id', 'job', 'address'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function students()
    {
        return $this->hasMany(Student::class);
    }
}
