<?php

namespace App\Imports;

use App\Models\User;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class StudentsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // prevent empty rows
        if (!isset($row['email'])) {
            return null;
        }

        $user = User::create([
            'name' => $row['name'],
            'email' => $row['email'],
            'password' => Hash::make($row['password']),
            'role_id' => 2
        ]);

        return new Student([
            'user_id' => $user->id,
            'roll_number' => $row['roll_number'] ?? null,
            'phone' => $row['phone'] ?? null,
            'gender' => isset($row['gender']) ? strtolower($row['gender']) : null,
            'status' => $row['status'] ?? 'active',
        ]);
    }
}