<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('student')->check()) {
            return redirect()->route('student.login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $student = Auth::guard('student')->user();
        if ($student->has_voted) {
            Auth::guard('student')->logout();
            return redirect()->route('student.login')->with('error', 'Akun ini sudah digunakan untuk memberikan suara. Hak pilih hanya berlaku satu kali.');
        }

        return $next($request);
    }
}