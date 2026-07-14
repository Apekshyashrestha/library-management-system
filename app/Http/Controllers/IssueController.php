<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Issue;
use App\Models\BooksItem;
use App\Models\Notification;
use App\Services\CirculationLogService;
use App\Services\CirculationRuleService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class IssueController extends Controller
{

    /**
     * Show Issue Page
     */
    public function index()
    {
        return view('issue.index');
    }


    /**
     * Search Student
     */
    public function show(Request $request)
    {

        $request->validate([
            'student_id' => 'required'
        ]);

        $student = Student::with([
            'issues' => function ($q) {
                $q->where('status', 'issued');
            },
            'issues.book.book'
        ])
        ->where('roll_no', $request->student_id)
        ->orWhere('name', 'like', '%' . $request->student_id . '%')
        ->first();


        if (!$student) {
            return back()->with('error', 'Student not found.');
        }

        return view('issue.show', compact('student'));
    }


    /**
     * ISSUE BOOK
     */
    public function store(Request $request)
    {

        $request->validate([
            'student_id' => 'required|exists:students,id',
            'barcode' => 'required'
        ]);


        $student = Student::findOrFail($request->student_id);
        $ruleService = app(CirculationRuleService::class);

        if (!$student->is_active) {
            return back()->with('error', 'This student is inactive. Activate the student before issuing a book.');
        }

        $bookItem = BooksItem::where('barcode', $request->barcode)->first();


        if (!$bookItem) {
            return back()->with('error', 'Book not found.');
        }


        if ($ruleService->hasUnpaidFine($student)) {
            return back()->with('error', 'Student has unpaid fine. Clear the fine before issuing another item.');
        }

        $rules = $ruleService->resolve($student, $bookItem->book);

        $allocationViolation = $ruleService->allocationViolation($student, $bookItem->book);

        if ($allocationViolation) {
            return back()->with('error', $allocationViolation);
        }



        /*
        |--------------------------------------------------------------------------
        | POLICY 2: Book already issued
        |--------------------------------------------------------------------------
        */

        $alreadyIssued = Issue::where('book_id', $bookItem->id)
            ->where('status', 'issued')
            ->exists();


        if ($alreadyIssued) {
            return back()->with('error', 'This book is already issued.');
        }



        /*
        |--------------------------------------------------------------------------
        | POLICY 3: Same book title already issued
        |--------------------------------------------------------------------------
        */

        $alreadyHasSameTitle = Issue::where('student_id', $student->id)
            ->whereHas('book', function ($q) use ($bookItem) {
                $q->where('book_id', $bookItem->book_id);
            })
            ->where('status', 'issued')
            ->exists();


        if ($alreadyHasSameTitle) {
            return back()->with('error', 'Student already has this book.');
        }



        /*
        |--------------------------------------------------------------------------
        | ISSUE BOOK
        |--------------------------------------------------------------------------
        */

        $issue = Issue::create([
            'student_id' => $student->id,
            'book_id' => $bookItem->id,
            'issued_at' => now(),
            'due_date' => now()->addDays($rules['issue_days']),
            'returned_at' => null,
            'status' => 'issued'
        ]);

        app(CirculationLogService::class)->record(
            $issue,
            'issued',
            'Issued by admin. Due date: ' . Carbon::parse($issue->due_date)->format('d M Y')
        );



        /*
        |--------------------------------------------------------------------------
        | NOTIFICATION: Book Issued
        |--------------------------------------------------------------------------
        */

        Notification::create([
            'student_id' => $student->id,
            'title' => 'Book Issued',
            'message' => 'Book "' . $bookItem->book->title . '" has been issued to you. Due date: ' . Carbon::parse($issue->due_date)->format('d M Y'),
            'type' => 'info'
        ]);


        return back()->with('success',
            $bookItem->book->title . " issued to " .
            $student->name .
            " (Roll No: " . $student->roll_no . ")"
        );
    }




    /**
     * RETURN BOOK
     */
    public function returnBook(Request $request)
    {

        $request->validate([
            'barcode' => 'required'
        ]);


        $bookItem = BooksItem::where('barcode', $request->barcode)->first();


        if (!$bookItem) {
            return back()->with('error', 'Book not found.');
        }



        /*
        |--------------------------------------------------------------------------
        | Find active issue
        |--------------------------------------------------------------------------
        */

        $issue = Issue::where('book_id', $bookItem->id)
            ->where('status', 'issued')
            ->whereNull('returned_at')
            ->first();


        if (!$issue) {
            return back()->with('error', 'No active allocation found for this book.');
        }

        $issue->load('student', 'book.book');
        $fine = app(CirculationRuleService::class)->calculateFine($issue);

        if ($fine['amount'] > 0 && (!$issue->fine_paid_at || $issue->fine < $fine['amount'])) {
            $issue->update([
                'fine' => $fine['amount'],
                'fine_days_late' => $fine['days_late'],
            ]);

            Notification::create([
                'student_id' => $issue->student_id,
                'title' => 'Fine Payment Required',
                'message' => 'Return blocked for "' . $bookItem->book->title . '". Late by ' . $fine['days_late'] . ' day(s). Fine: Rs ' . $fine['amount'] . '. Please clear the fine at the library counter.',
                'type' => 'danger'
            ]);

            app(CirculationLogService::class)->record(
                $issue,
                'return_blocked_fine',
                'Return blocked. Late by ' . $fine['days_late'] . ' day(s). Fine: Rs ' . $fine['amount']
            );

            return back()->with('error', 'Cannot return this item until the fine is cleared. Late by ' . $fine['days_late'] . ' day(s). Fine: Rs ' . $fine['amount']);
        }



        /*
        |--------------------------------------------------------------------------
        | UPDATE RETURN
        |--------------------------------------------------------------------------
        */

        $issue->update([
            'returned_at' => now(),
            'status' => 'returned',
            'fine' => $fine['amount'],
            'fine_days_late' => $fine['days_late'],
        ]);

        app(CirculationLogService::class)->record(
            $issue,
            'returned',
            $fine['amount'] > 0
                ? 'Returned after fine clearance. Fine: Rs ' . $fine['amount']
                : 'Returned successfully.'
        );



        /*
        |--------------------------------------------------------------------------
        | NOTIFICATION: Book Returned
        |--------------------------------------------------------------------------
        */

        Notification::create([
            'student_id' => $issue->student_id,
            'title' => 'Book Returned',
            'message' => 'You returned "' . $bookItem->book->title . '" successfully.',
            'type' => 'success'
        ]);



        /*
        |--------------------------------------------------------------------------
        | Check Fine
        |--------------------------------------------------------------------------
        */

        $fineMessage = $fine['amount'] > 0
            ? ' | Late by ' . $fine['days_late'] . ' day(s). Fine cleared: Rs ' . $fine['amount']
            : '';



        return back()->with('success',
            $bookItem->book->title . " returned from " .
            $issue->student->name .
            " at " . now()->format('d M Y, h:i A') .
            $fineMessage
        );
    }

    public function returnPage($id)
    {
        $issue = Issue::with('student', 'book.book')->findOrFail($id);
        $fine = app(CirculationRuleService::class)->calculateFine($issue);

        return view('issue.return', compact('issue', 'fine'));
    }

    public function fines(Request $request)
    {
        $search = trim((string) $request->get('search', ''));
        $ruleService = app(CirculationRuleService::class);

        $issues = Issue::with('student', 'book.book')
            ->where(function ($query) {
                $query->where('fine', '>', 0)
                    ->orWhere(function ($overdue) {
                        $overdue->where('status', 'issued')
                            ->whereDate('due_date', '<', now()->toDateString());
                    });
            })
            ->when($search, function ($query) use ($search) {
                $query->where(function ($nested) use ($search) {
                    $nested->whereHas('student', function ($studentQuery) use ($search) {
                        $studentQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('roll_no', 'like', "%{$search}%");
                    })
                    ->orWhereHas('book', function ($bookItemQuery) use ($search) {
                        $bookItemQuery->where('barcode', 'like', "%{$search}%")
                            ->orWhereHas('book', function ($bookQuery) use ($search) {
                                $bookQuery->where('title', 'like', "%{$search}%");
                            });
                    });
                });
            })
            ->latest()
            ->get()
            ->map(function (Issue $issue) use ($ruleService) {
                $fine = $ruleService->calculateFine($issue);
                $hasUnpaidFine = $fine['amount'] > 0
                    && (!$issue->fine_paid_at || $issue->fine < $fine['amount']);

                $issue->live_fine_amount = $hasUnpaidFine ? $fine['amount'] : 0;
                $issue->live_days_late = $fine['days_late'];
                $issue->live_fine_per_day = $fine['fine_per_day'];

                return $issue;
            })
            ->filter(fn (Issue $issue) => $issue->live_fine_amount > 0)
            ->values();

        $totalFine = $issues->sum('live_fine_amount');

        return view('issue.fines', compact('issues', 'search', 'totalFine'));
    }

    public function payFine(Request $request, Issue $issue)
    {
        $validated = $request->validate([
            'remarks' => ['required', 'string', 'max:1000'],
        ]);

        $issue->load('student', 'book.book');
        $fine = app(CirculationRuleService::class)->calculateFine($issue);

        if ($fine['amount'] <= 0) {
            return back()->with('error', 'This issue has no fine to clear.');
        }

        $issue->update([
            'fine' => $fine['amount'],
            'fine_days_late' => $fine['days_late'],
            'fine_paid_at' => now(),
            'fine_cleared_by_admin_id' => auth('admin')->id(),
            'fine_clear_remarks' => $validated['remarks'],
        ]);

        app(CirculationLogService::class)->record(
            $issue,
            'fine_cleared',
            'Fine cleared. Late by ' . $fine['days_late'] . ' day(s). Fine: Rs ' . $fine['amount'] . '. Remarks: ' . $validated['remarks']
        );

        $newDueDate = now()->addDay()->toDateString();
        $issue->update([
            'due_date' => $newDueDate,
            'fine' => 0,
            'fine_days_late' => 0,
        ]);

        Notification::create([
            'student_id' => $issue->student_id,
            'title' => 'Fine Cleared',
            'message' => 'Fine of Rs ' . $fine['amount'] . ' for "' . $issue->book->book->title . '" has been cleared. Please return the book by ' . Carbon::parse($newDueDate)->format('d M Y') . ' to avoid a new fine.',
            'type' => 'success'
        ]);

        return back()->with('success', 'Fine cleared. Due date moved to tomorrow. If the book is not returned by then, fine will start again.');
    }

}
