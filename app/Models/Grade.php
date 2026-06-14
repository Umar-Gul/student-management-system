<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Student;
use App\Models\Course;

class Grade extends Model
{
    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'student_id',
        'course_id',
        'marks',
        'grade',
        'status'
    ];

    /**
     * Grade belongs to one student
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Grade belongs to one course
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}