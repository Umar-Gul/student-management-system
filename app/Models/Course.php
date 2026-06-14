<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Enrollment;
use App\Models\Student;

class Course extends Model
{
    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'name',
        'code',
        'description',
        'credit_hours',
        'teacher_id',
        'status'
    ];

    /**
     * Course belongs to a Teacher (User)
     */
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    /**
     * Course has many enrollments
     */
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Course has many students (MANY TO MANY via enrollments)
     */
    public function students()
{
    return $this->belongsToMany(Student::class, 'enrollments')
        ->withPivot('id')
        ->withTimestamps();
}

public function results()
{
    return $this->hasMany(Result::class);
}
}