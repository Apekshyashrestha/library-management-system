<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Models\Notification;
use App\Models\Issue;
use Carbon\Carbon;
use App\Models\Book;
use App\Models\StudentBookRequest;
use App\Services\CirculationRuleService;
use App\Services\BookRecommendationService;
use App\Models\Notice;

class FrontendController extends Controller
{
    public function home()
    {
        $notices = Notice::active()->latest()->take(6)->get();
        $banner  = Notice::active()->where('is_banner', true)->latest()->first();
        $latestBooks = Book::with('category')->latest()->take(6)->get();
        $stats = [
            'books' => Book::count(),
            'students' => Student::count(),
            'issued' => Issue::where('status', 'issued')->count(),
            'notices' => Notice::active()->count(),
        ];

        return view('Frontend.home', compact('notices', 'banner', 'latestBooks', 'stats'));
    }

    public function contact()
    {
        return view('Frontend.contact');
    }

    public function loginPage()
    {
        return view('Frontend.login');
    }

public function ajaxSearch(Request $request)
{
    $query = $request->input('query');

    $books = Book::where('title','like',"%$query%")
        ->orWhere('author','like',"%$query%")
        ->orWhere('isbn','like',"%$query%")
        ->take(10)
        ->get();

    return view('Frontend.partials.book-search-results', compact('books'));
}

    // handle login
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required', // email OR roll number
            'password' => 'required'
        ]);

        // find student by email OR roll_no
        $student = Student::where('email', $request->login)
            ->orWhere('roll_no', $request->login)
            ->first();

        // check password
        if ($student && Hash::check($request->password, $student->password)) {

            // store session
            Session::put('student_id', $student->id);

            return redirect()->route('student.dashboard');
        }

        return back()->withErrors([
            'login' => 'Invalid email/roll number or password'
        ]);
    }


public function student_dashboard()
{
    if (!Session::has('student_id')) {
        return redirect()->route('student.login');
    }

    $student_id = Session::get('student_id');

    $issues = Issue::with('book.book')
        ->where('student_id',$student_id)
        ->latest()
        ->get();

    $this->notifyDueSoon($student_id);

    $ruleService = app(CirculationRuleService::class);
    $fineDetails = $issues->map(function ($issue) use ($ruleService) {
        $fine = $ruleService->calculateFine($issue);
        $hasUnpaidFine = $fine['amount'] > 0
            && (!$issue->fine_paid_at || $issue->fine < $fine['amount']);

        return [
            'issue' => $issue,
            'days_late' => $fine['days_late'],
            'amount' => $hasUnpaidFine ? $fine['amount'] : 0,
            'paid' => (bool) $issue->fine_paid_at && !$hasUnpaidFine,
        ];
    })->filter(fn ($fine) => $fine['amount'] > 0 || $fine['paid']);

    $unpaidFineTotal = $fineDetails->sum('amount');

    $borrowed = $issues->where('status','issued')->count();

    $overdue = $issues->filter(function($i){
        return $i->status == 'issued' && Carbon::parse($i->due_date)->isPast();
    })->count();

    $activeIssues = $issues->where('status', 'issued');
    $pastIssues = $issues->where('status', 'returned');
    $dueSoon = $activeIssues->filter(function ($issue) {
        $dueDate = Carbon::parse($issue->due_date);

        return $dueDate->isFuture() && now()->diffInDays($dueDate, false) <= 5;
    });

    $pending = 0; // optional if you implement book requests later
    $recommendations = app(BookRecommendationService::class)->recommendForStudent($student_id, 6);

    return view('Frontend.student.dashboard',compact(
        'issues',
        'borrowed',
        'overdue',
        'pending',
        'fineDetails',
        'unpaidFineTotal',
        'activeIssues',
        'pastIssues',
        'dueSoon',
        'recommendations'
    ));
}
// My Books

public function mybook()
{
    if (!Session::has('student_id')) {
        return redirect()->route('student.login');
    }

    $student_id = Session::get('student_id');

    $issues = Issue::with('book.book')
        ->where('student_id', $student_id)
        ->latest()
        ->get();

    $currentIssues = $issues->where('status', 'issued');
    $previousIssues = $issues->where('status', 'returned');

    return view('Frontend.student.my-books', compact('issues', 'currentIssues', 'previousIssues'));
}

    // Request Book
    public function requestBook()
    {
        if (!Session::has('student_id')) {
            return redirect()->route('student.login');
        }

        $student = Student::find(Session::get('student_id'));
        $requests = StudentBookRequest::where('student_id', $student->id)
            ->latest()
            ->get();

return view('Frontend.student.request-books', compact('student', 'requests'));    }

    public function availabilitySearch(Request $request)
    {
        $query = trim($request->get('query', ''));

        if (strlen($query) < 2) {
            return view('Frontend.partials.book-availability-results', [
                'books' => collect(),
            ]);
        }

        $books = Book::with(['items.issue' => function ($q) {
                $q->where('status', 'issued');
            }, 'category'])
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                    ->orWhere('author', 'like', "%{$query}%")
                    ->orWhere('isbn', 'like', "%{$query}%")
                    ->orWhereHas('items', function ($itemQuery) use ($query) {
                        $itemQuery->where('barcode', 'like', "%{$query}%");
                    });
            })
            ->limit(8)
            ->get()
            ->map(function ($book) {
                $total = $book->items->count();
                $issued = $book->items->filter(fn ($item) => $item->issue)->count();
                $book->available_count = max($total - $issued, 0);
                $book->issued_count = $issued;
                $book->total_item_count = $total;

                return $book;
            });

        return view('Frontend.partials.book-availability-results', compact('books'));
    }

    public function bookDetail(Book $book)
    {
        if (!Session::has('student_id')) {
            return redirect()->route('student.login');
        }

        $book->load(['items.issue.student', 'category', 'faculty']);
        $totalItems = $book->items->count();
        $issuedItems = $book->items->filter(fn ($item) => $item->issue && $item->issue->status === 'issued')->count();
        $availableItems = max($totalItems - $issuedItems, 0);

        return view('Frontend.student.book-detail', compact(
            'book',
            'totalItems',
            'issuedItems',
            'availableItems'
        ));
    }

    public function changePassword()
    {
        if (!Session::has('student_id')) {
            return redirect()->route('student.login');
        }

        return view('Frontend.student.change-password');
    }

    public function updatePassword(Request $request)
    {
        if (!Session::has('student_id')) {
            return redirect()->route('student.login');
        }

        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $student = Student::findOrFail(Session::get('student_id'));

        if (!Hash::check($request->current_password, $student->password)) {
            return back()->withErrors([
                'current_password' => 'Current password is incorrect.',
            ]);
        }

        $student->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password changed successfully.');
    }

    private function notifyDueSoon(int $studentId): void
    {
        $issues = Issue::with('book.book')
            ->where('student_id', $studentId)
            ->where('status', 'issued')
            ->get();

        foreach ($issues as $issue) {
            $dueDate = Carbon::parse($issue->due_date);
            $daysLeft = now()->diffInDays($dueDate, false);

            if ($daysLeft < 0 || $daysLeft > 5) {
                continue;
            }

            $message = 'Book "' . ($issue->book->book->title ?? 'N/A') . '" is due on ' . $dueDate->format('d M Y') . '.';

            Notification::firstOrCreate([
                'student_id' => $studentId,
                'title' => 'Book Due Soon',
                'message' => $message,
            ], [
                'type' => 'warning',
                'is_read' => false,
            ]);
        }
    }

   

    // Logout
    public function logout()
    {
        Session::forget('student_id');

        return redirect()->route('student.login');
    }
}
