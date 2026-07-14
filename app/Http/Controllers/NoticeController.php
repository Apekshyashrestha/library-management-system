<?php

namespace App\Http\Controllers;

use App\Models\Notice;
use App\Models\Student;
use App\Models\Notification;
use Illuminate\Http\Request;

class NoticeController extends Controller
{
    public function index()
    {
        $notices = Notice::latest()->paginate(20);
        $students = Student::orderBy('name')->get();
        return view('admin.notices.index', compact('notices', 'students'));
    }

    public function create()
    {
        $students = Student::orderBy('name')->get();
        return view('admin.notices.create', compact('students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'message' => 'required|string',
            'type'    => 'required|in:info,warning,urgent',
            'send_to' => 'nullable|in:portal,all,selected',
            'student_ids' => 'nullable|array',
            'student_ids.*' => 'exists:students,id',
            'file'    => 'nullable|file|mimes:jpg,jpeg,png,gif,pdf|max:4096',
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $file     = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('notices'), $filename);
            $filePath = 'notices/' . $filename;
        }

        $notice = Notice::create([
            'title'        => $request->title,
            'message'      => $request->message,
            'type'         => $request->type,
            'file_path'    => $filePath,
            'is_banner'    => $request->boolean('is_banner'),
            'is_active'    => $request->boolean('is_active', true),
            'published_at' => now(),
        ]);

        // Optionally broadcast to students via notifications
        if ($request->filled('send_to') && $request->send_to !== 'portal') {
            $this->broadcastToStudents($notice, $request->send_to, $request->input('student_ids', []));
        }

        return redirect()->route('notices.index')->with('success', 'Notice published successfully!');
    }

    public function toggle($id)
    {
        $notice = Notice::findOrFail($id);
        $notice->update(['is_active' => !$notice->is_active]);
        return back()->with('success', 'Notice status updated.');
    }

    public function toggleBanner($id)
    {
        $notice = Notice::findOrFail($id);
        // Only one banner active at a time
        if (!$notice->is_banner) {
            Notice::where('is_banner', true)->update(['is_banner' => false]);
        }
        $notice->update(['is_banner' => !$notice->is_banner]);
        return back()->with('success', 'Banner status updated.');
    }

    public function destroy($id)
    {
        $notice = Notice::findOrFail($id);
        if ($notice->file_path && file_exists(public_path($notice->file_path))) {
            unlink(public_path($notice->file_path));
        }
        $notice->delete();
        return back()->with('success', 'Notice deleted.');
    }

    public function sendToStudents(Request $request, $id)
    {
        $request->validate([
            'send_to' => 'required|in:all,selected',
            'student_ids' => 'nullable|array',
            'student_ids.*' => 'exists:students,id',
        ]);

        $notice   = Notice::findOrFail($id);
        $sendTo   = $request->input('send_to', 'all');
        $ids      = $request->input('student_ids', []);
        $sent     = $this->broadcastToStudents($notice, $sendTo, $ids);
        return back()->with('success', "Notice sent to {$sent} student(s).");
    }

    private function broadcastToStudents(Notice $notice, string $sendTo, array $studentIds): int
    {
        if ($sendTo === 'selected' && count($studentIds) === 0) {
            return 0;
        }

        $query = Student::query();
        if ($sendTo === 'selected' && count($studentIds)) {
            $query->whereIn('id', $studentIds);
        }
        $students = $query->get();

        $typeMap = ['info' => 'info', 'warning' => 'warning', 'urgent' => 'error'];
        $type    = $typeMap[$notice->type] ?? 'info';

        foreach ($students as $student) {
            Notification::firstOrCreate(
                [
                    'student_id' => $student->id,
                    'title'      => $notice->title,
                    'message'    => $notice->message,
                ],
                [
                    'type'    => $type,
                    'is_read' => false,
                ]
            );
        }

        return $students->count();
    }
}
