<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    const METHODS = [
        'cash' => 'نقداً',
        'bank_transfer' => 'تحويل بنكي',
        'cheque' => 'شيك',
        'card' => 'بطاقة',
    ];

    protected $fillable = ['student_id', 'amount', 'paid_at', 'method', 'reference', 'notes', 'received_by'];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'date',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function getMethodNameAttribute()
    {
        return self::METHODS[$this->method] ?? $this->method;
    }

    public function getReceiptNoAttribute()
    {
        return 'R-' . str_pad($this->id, 6, '0', STR_PAD_LEFT);
    }
}
