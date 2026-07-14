<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Department;
use App\Models\ItemCategory;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\StudentsImport;

class StudentController extends Controller
{
    
    
    /* ================= SHOW ALL STUDENTS ================= */
 public function index(Request $request)
{
    $query = $request->search;

    $students = Student::with('department')
        ->withCount(['issues as active_issues_count' => fn($q) => $q->where('status', 'issued')])
        ->when($query, function ($q) use ($query) {
            $q->where(function($q2) use ($query){
                $q2->where('name','like',"%$query%")
                   ->orWhere('roll_no','like',"%$query%")
                   ->orWhere('email','like',"%$query%")
                   ->orWhere('contact_number','like',"%$query%")
                   ->orWhere('address','like',"%$query%");
            });
        })
        ->latest()
        ->paginate(15);

    return view('students.index', compact('students','query'));
}

    /* ================= DOWNLOAD CSV TEMPLATE ================= */
    public function downloadTemplate()
    {
        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="students_template.csv"',
        ];

        $rows = [
            ['name', 'roll_no', 'email', 'contact_number', 'address'],
            ['John Doe', 'BCE001', 'john.doe@example.com', '9800000001', 'Godawari, Lalitpur'],
            ['Jane Smith', 'BCE002', 'jane.smith@example.com', '9800000002', 'Satdobato, Lalitpur'],
        ];

        $callback = function () use ($rows) {
            $handle = fopen('php://output', 'w');
            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /* ================= SHOW CREATE FORM ================= */
    public function create()
    {
        $faculties = Department::all();
        $categories=Category::all();

        return view('students.create', compact('faculties','categories'));
    }

    /* ================= STORE STUDENT ================= */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string',
            'roll_no'  => 'required|unique:students,roll_no',
            'email'    => 'required|email|unique:students,email',
            'contact_number' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:500',
            'password' => 'nullable|min:6',
            'faculty'  => 'required|int',
            'category'=>'required|int',
        ]);

        Student::create([
            'name'     => $request->name,
            'roll_no'  => $request->roll_no,
            'email'    => $request->email,
            'contact_number' => $request->contact_number,
            'address' => $request->address,
            'password' => $request->password
                            ? Hash::make($request->password)
                            : null,
            'faculty_id'  => $request->faculty,
            'category_id'=>$request->category,
        ]);

        return redirect()->route('student.index')
                         ->with('success', 'Student added successfully!');
    }
    public function importPage()
{
    $faculties = Department::all();
    $categories = Category::all();

    return view('students.import', compact('faculties','categories'));
}
public function importStudents(Request $request)
{
    $request->validate([
        'faculty'  => 'required|int',
        'category' => 'required|int',
        'file'     => 'required|mimes:csv,txt|max:2048', // CSV ONLY
    ]);

    try {
        $import = new StudentsImport($request->faculty, $request->category);
        Excel::import($import, $request->file('file'));

        $message = "{$import->inserted} students imported successfully.";
        if ($import->skipped > 0) {
            $message .= " {$import->skipped} rows skipped.";
        }

        $importSummary = [
            'inserted' => $import->inserted,
            'skipped' => $import->skipped,
            'skipped_rows' => $import->skippedRows,
        ];

        return redirect()
            ->route('student.index')
            ->with('success', $message)
            ->with('import_summary', $importSummary)
            ->with('import_errors', $import->errors);

    } catch (\Exception $e) {
        return back()->withErrors(['file' => 'Import failed: ' . $e->getMessage()]);
    }
}
    /* ================= SHOW EDIT FORM ================= */
    public function edit($id)
    {
        $student = Student::findOrFail($id);

        $faculties = Department::all();
        $categories = Category::all();
        return view('students.edit', compact('student', 'faculties', 'categories'));
    }

    /* ================= UPDATE STUDENT ================= */
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'name'     => 'required|string',
            'roll_no'  => 'required|unique:students,roll_no,' . $student->id,
            'email'    => 'required|email|unique:students,email,' . $student->id,
            'contact_number' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:500',
            'password' => 'nullable|min:6',
            'faculty'  => 'required|int',
            'category' => 'required|int',
        ]);

        $student->update([
            'name'     => $request->name,
            'roll_no'  => $request->roll_no,
            'email'    => $request->email,
            'contact_number' => $request->contact_number,
            'address' => $request->address,
            'faculty_id'  => $request->faculty,
            'category_id' => $request->category,
            'password'   => $request->password
                    ? Hash::make($request->password)
                    : $student->password, // keep existing password if empty                           
        ]);

        return redirect()->route('student.index')
                         ->with('success', 'Student updated successfully!');
    }

    public function bulkStatus(Request $request)
    {
        $validated = $request->validate([
            'student_ids' => ['required', 'array', 'min:1'],
            'student_ids.*' => ['exists:students,id'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $isActive = $validated['status'] === 'active';

        $updated = Student::whereIn('id', $validated['student_ids'])
            ->update(['is_active' => $isActive]);

        return redirect()
            ->route('student.index')
            ->with('success', $updated . ' student(s) marked as ' . ($isActive ? 'active' : 'inactive') . '.');
    }

    /* ================= DELETE STUDENT ================= */
    public function destroy($id)
    {
        $student = Student::withCount([
            'issues as active_issues_count' => fn($q) => $q->where('status', 'issued'),
        ])->findOrFail($id);

        if ($student->active_issues_count > 0) {
            return redirect()->back()->with('error',
                "Cannot delete \"{$student->name}\" — they have {$student->active_issues_count} book(s) currently issued.");
        }

        $student->delete();

        return redirect()->route('student.index')
                         ->with('success', 'Student deleted successfully!');
    }
}
