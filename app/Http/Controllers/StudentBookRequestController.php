<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\StudentBookRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class StudentBookRequestController extends Controller
{
    public function store(Request $request)
    {
        if (!Session::has('student_id')) {
            return redirect()->route('student.login');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'nullable|string|max:255',
            'isbn' => 'nullable|string|max:100',
            'reason' => 'nullable|string|max:1000',
        ]);

        StudentBookRequest::create($validated + [
            'student_id' => Session::get('student_id'),
            'status' => 'pending',
        ]);

        return back()->with('success', 'Your book request has been sent to the library admin.');
    }

    public function adminIndex(Request $request)
    {
        $query = StudentBookRequest::with('student.department', 'student.patronCategory', 'reviewer')
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%")
                    ->orWhereHas('student', function ($studentQuery) use ($search) {
                        $studentQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('roll_no', 'like', "%{$search}%");
                    });
            });
        }

        $requests = $query->paginate(20)->withQueryString();
        $pendingCount = StudentBookRequest::where('status', 'pending')->count();

        return view('bookrequests.index', compact('requests', 'pendingCount'));
    }

    public function updateStatus(Request $request, StudentBookRequest $bookRequest)
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected',
            'admin_note' => 'nullable|string|max:1000',
        ]);

        $bookRequest->update([
            'status' => $validated['status'],
            'admin_note' => $validated['admin_note'] ?? null,
            'reviewed_by' => auth('admin')->id(),
            'reviewed_at' => now(),
        ]);

        Notification::create([
            'student_id' => $bookRequest->student_id,
            'title' => 'Book Request ' . ucfirst($validated['status']),
            'message' => 'Your request for "' . $bookRequest->title . '" has been ' . $validated['status'] . '.'
                . (!empty($validated['admin_note']) ? ' Note: ' . $validated['admin_note'] : ''),
            'type' => $validated['status'] === 'approved' ? 'success' : 'warning',
        ]);

        return back()->with('success', 'Book request marked as ' . $validated['status'] . '.');
    }
}
