<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{

  public function index()
{
    $student_id = session('student_id');

    $notifications = Notification::where('student_id', $student_id)
        ->latest()
        ->get();
        

    return view('Frontend.student.notifications', compact('notifications'));
}

public function markRead($id)
{
    Notification::where('id',$id)->update([
        'is_read' => 1
    ]);

    return response()->json(['success'=>true]);
}

public function markAll()
{
    Notification::where('student_id',session('student_id'))
        ->update(['is_read'=>1]);

    return response()->json(['success'=>true]);
}
}