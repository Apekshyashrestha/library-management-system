<?php

namespace App\Http\Controllers;

use App\Models\CirculationLog;
use Illuminate\Http\Request;

class CirculationLogController extends Controller
{
    public function index(Request $request)
    {
        $query = CirculationLog::query()->latest();

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('student_name', 'like', "%{$search}%")
                    ->orWhere('student_roll_no', 'like', "%{$search}%")
                    ->orWhere('book_title', 'like', "%{$search}%")
                    ->orWhere('barcode', 'like', "%{$search}%")
                    ->orWhere('admin_name', 'like', "%{$search}%");
            });
        }

        $logs = $query->paginate(20)->withQueryString();
        $actions = CirculationLog::select('action')->distinct()->orderBy('action')->pluck('action');

        return view('circulationlogs.index', compact('logs', 'actions'));
    }
}
