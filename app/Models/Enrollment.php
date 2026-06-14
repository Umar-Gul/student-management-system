<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Student;
use App\Models\Course;

class Enrollment extends Model
{
    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'student_id',
        'course_id',
        'enrollment_date',
        'status'
    ];

    /**
     * Enrollment belongs to one student
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Enrollment belongs to one course
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}