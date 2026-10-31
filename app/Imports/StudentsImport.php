<?php

namespace App\Imports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;

class StudentsImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            if (empty($row['nama_lengkap']) || empty($row['nis'])) {
                continue;
            }

            Student::firstOrCreate(
                ['nis' => $row['nis']],
                [
                    'name'  => $row['nama_lengkap'],
                    'class' => $row['kelas'] ?? null,
                    'token' => $this->generateToken(),
                ]
            );
        }
    }

    private function generateToken(): string
    {
        do {
            $token = substr(md5(uniqid(mt_rand(), true)), 0, 12);
        } while (Student::where('token', $token)->exists());

        return $token;
    }
}