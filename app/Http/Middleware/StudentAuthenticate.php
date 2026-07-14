<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class StudentAuthenticate
{
    public function handle(Request $request, Closure $next)
    {
        if (!Session::has('student_id')) {
            return redirect()->route('student.login');
        }

        return $next($request);
    }
}