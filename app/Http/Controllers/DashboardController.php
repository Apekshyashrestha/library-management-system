<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Book;
use App\Models\BooksItem;
use App\Models\Issue;
use App\Models\Department;
use App\Models\Category;
use App\Models\ItemCategory;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ── Core counts ──
        $totalStudents   = Student::count();
        $totalBooks      = Book::count();
        $totalCopies     = BooksItem::count();
        $issuedBooks     = Issue::where('status', 'issued')->count();
        $returnedBooks   = Issue::where('status', 'returned')->count();
        $availableCopies = $totalCopies - $issuedBooks;
        $overdueBooks    = Issue::where('status', 'issued')->where('due_date', '<', now())->count();
        $departments     = Department::count();
        $categories      = Category::count();

        // ── Monthly issue trend (last 7 months) ──
        $months      = collect();
        $issueCounts = collect();
        $returnCounts = collect();

        for ($i = 6; $i >= 0; $i--) {
            $date  = now()->subMonths($i);
            $label = $date->format('M Y');
            $months->push($label);

            $issueCounts->push(
                Issue::whereYear('issued_at', $date->year)
                     ->whereMonth('issued_at', $date->month)
                     ->where('status', 'issued')
                     ->count()
            );
            $returnCounts->push(
                Issue::whereYear('issued_at', $date->year)
                     ->whereMonth('issued_at', $date->month)
                     ->where('status', 'returned')
                     ->count()
            );
        }

        // ── Books by catalog category (top 8) ──
        $categoryStats = ItemCategory::withCount('books')
            ->orderByDesc('books_count')
            ->take(8)
            ->get();

        // ── Books by department (top 6) ──
        $deptStats = Department::withCount('books')
            ->orderByDesc('books_count')
            ->take(6)
            ->get();

        // ── Recent activity ──
        $recentIssues = Issue::with(['student', 'book.book'])
            ->latest()
            ->take(10)
            ->get();

        // ── Top 5 most borrowed books ──
        $topBooks = BooksItem::select('books_items.book_id', DB::raw('COUNT(*) as borrow_count'))
            ->join('issues', 'issues.book_id', '=', 'books_items.id')
            ->groupBy('books_items.book_id')
            ->orderByDesc('borrow_count')
            ->with('book')
            ->take(5)
            ->get();

        return view('test', compact(
            'totalStudents', 'totalBooks', 'totalCopies',
            'issuedBooks', 'returnedBooks', 'availableCopies',
            'overdueBooks', 'departments', 'categories',
            'months', 'issueCounts', 'returnCounts',
            'categoryStats', 'deptStats',
            'recentIssues', 'topBooks'
        ));
    }
}