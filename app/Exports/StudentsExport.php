<?php

namespace App\Exports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class StudentsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Student::with('user')->get()->map(function ($student) {
            return [
                'name'        => $student->user->name,
                'email'       => $student->user->email,
                'roll_number' => $student->roll_number,
                'phone'       => $student->phone,
                'gender'      => $student->gender,
                'status'      => $student->status,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Name',
            'Email',
            'Roll Number',
            'Phone',
            'Gender',
            'Status'
        ];
    }
}