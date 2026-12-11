<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    const ROLE_ADMIN = 'admin';
    const ROLE_TEACHER = 'teacher';
    const ROLE_ACCOUNTANT = 'accountant';
    const ROLE_STUDENT = 'student';
    const ROLE_PARENT = 'parent';

    const ROLES = [
        self::ROLE_ADMIN => 'مدير النظام',
        self::ROLE_TEACHER => 'معلم',
        self::ROLE_ACCOUNTANT => 'محاسب',
        self::ROLE_STUDENT => 'طالب',
        self::ROLE_PARENT => 'ولي أمر',
    ];

    protected $fillable = [
        'name', 'email', 'password', 'role',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            // plain passwords are hashed (bcrypt) automatically on save
            'password' => 'hashed',
        ];
    }

    public function guardian()
    {
        return $this->hasOne(Guardian::class);
    }

    public function student()
    {
        return $this->hasOne(Student::class);
    }

    public function teacher()
    {
        return $this->hasOne(Teacher::class);
    }

    public function hasRole(...$roles)
    {
        return in_array($this->role, $roles, true);
    }

    public function isAdmin()
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function getRoleNameAttribute()
    {
        return self::ROLES[$this->role] ?? $this->role;
    }
}
