<?php
namespace App\Imports;

use App\Models\Student;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;

class StudentsImport implements ToCollection, WithHeadingRow
{
    protected $faculty;
    protected $category;
    public $inserted = 0;
    public $skipped = 0;
    public $errors = [];
    public $skippedRows = [];

    public function __construct($faculty, $category)
    {
        $this->faculty = $faculty;
        $this->category = $category;
    }

    public function collection(Collection $rows)
    {
        $existingStudents = Student::get(['roll_no', 'email']);
        $existingRollNos = $existingStudents
            ->pluck('roll_no')
            ->filter()
            ->mapWithKeys(fn ($rollNo) => [mb_strtolower(trim($rollNo)) => true])
            ->toArray();
        $existingEmails = $existingStudents
            ->pluck('email')
            ->filter()
            ->mapWithKeys(fn ($email) => [mb_strtolower(trim($email)) => true])
            ->toArray();

        $toInsert = [];
        $now = now();

        foreach ($rows as $index => $row) {
            $rowNum = $index + 2;
            $name = trim((string) Arr::get($row, 'name', ''));
            $rollNo = trim((string) Arr::get($row, 'roll_no', ''));
            $email = trim((string) Arr::get($row, 'email', ''));
            $contactNumber = trim((string) Arr::get($row, 'contact_number', ''));
            $address = trim((string) Arr::get($row, 'address', ''));

            if ($name === '' || $rollNo === '' || $email === '') {
                $this->recordSkip($rowNum, $name, $rollNo, $email, $contactNumber, $address, 'Name, roll number, and email are required.');
                continue;
            }

            if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->recordSkip($rowNum, $name, $rollNo, $email, $contactNumber, $address, 'Invalid email format.');
                continue;
            }

            $normalizedRollNo = mb_strtolower($rollNo);
            $normalizedEmail = mb_strtolower($email);

            if (isset($existingRollNos[$normalizedRollNo])) {
                $this->recordSkip($rowNum, $name, $rollNo, $email, $contactNumber, $address, "Roll no '{$rollNo}' already exists.");
                continue;
            }

            if (isset($existingEmails[$normalizedEmail])) {
                $this->recordSkip($rowNum, $name, $rollNo, $email, $contactNumber, $address, "Email '{$email}' already exists.");
                continue;
            }

            // Track duplicates within the uploaded file itself.
            $existingRollNos[$normalizedRollNo] = true;
            $existingEmails[$normalizedEmail] = true;

            $toInsert[] = [
                'name'        => $name,
                'roll_no'     => $rollNo,
                'email'       => $email,
                'contact_number' => $contactNumber !== '' ? $contactNumber : null,
                'address'     => $address !== '' ? $address : null,
                'is_active'   => true,
                'password'    => '$default$',
                'faculty_id'  => $this->faculty,
                'category_id' => $this->category,
                'created_at'  => $now,
                'updated_at'  => $now,
            ];
        }

        // Bulk insert in chunks — very fast
        foreach (array_chunk($toInsert, 100) as $chunk) {
            DB::table('students')->insert($chunk);
            $this->inserted += count($chunk);
        }
    }

    protected function recordSkip(
        int $rowNum,
        string $name,
        string $rollNo,
        string $email,
        string $contactNumber,
        string $address,
        string $reason
    ): void
    {
        $this->skipped++;
        $this->errors[] = "Row {$rowNum}: {$reason}";
        $this->skippedRows[] = [
            'row' => $rowNum,
            'name' => $name !== '' ? $name : '-',
            'roll_no' => $rollNo !== '' ? $rollNo : '-',
            'email' => $email !== '' ? $email : '-',
            'contact_number' => $contactNumber !== '' ? $contactNumber : '-',
            'address' => $address !== '' ? $address : '-',
            'reason' => $reason,
        ];
    }
}
