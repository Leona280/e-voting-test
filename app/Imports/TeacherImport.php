<?php

namespace App\Imports;

use App\Models\Teacher;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;

class TeachersImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            if (empty($row['nama_lengkap']) || empty($row['nip'])) {
                continue;
            }

            Teacher::firstOrCreate(
                ['nip' => $row['nip']],
                [
                    'name'  => $row['nama_lengkap'],
                    'token' => Teacher::generateToken(),
                ]
            );
        }
    }
}