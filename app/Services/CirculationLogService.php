<?php

namespace App\Services;

use App\Models\CirculationLog;
use App\Models\Issue;

class CirculationLogService
{
    public function record(Issue $issue, string $action, ?string $remarks = null): CirculationLog
    {
        $issue->loadMissing('student', 'book.book');
        $admin = auth('admin')->user();
        $bookItem = $issue->book;
        $book = $bookItem?->book;

        return CirculationLog::create([
            'issue_id' => $issue->id,
            'student_id' => $issue->student_id,
            'book_item_id' => $bookItem?->id,
            'book_id' => $book?->id,
            'admin_id' => $admin?->id,
            'action' => $action,
            'student_name' => $issue->student?->name,
            'student_roll_no' => $issue->student?->roll_no,
            'book_title' => $book?->title,
            'barcode' => $bookItem?->barcode,
            'admin_name' => $admin?->username,
            'issued_at' => $issue->issued_at,
            'due_date' => $issue->due_date,
            'returned_at' => $issue->returned_at,
            'fine_amount' => (int) $issue->fine,
            'fine_days_late' => (int) $issue->fine_days_late,
            'remarks' => $remarks,
        ]);
    }
}
