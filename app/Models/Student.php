<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Enrollment;
use App\Models\Attendance;
use App\Models\Grade;

class Student extends Model
{
    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'user_id',
        'roll_number',
        'phone',
        'date_of_birth',
        'address',
        'gender',
        'status'
    ];

    /**
     * Student belongs to one User (login account)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function courses()
{
    return $this->belongsToMany(Course::class, 'enrollments');
}

    /**
     * Student has many course enrollments
     */
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Student has many attendance records
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Student has many grades
     */
    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    public function results()
{
    return $this->hasMany(Result::class);
}
}