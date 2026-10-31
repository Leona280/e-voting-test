<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentLoginController extends Controller
{
    public function showLogin()
    {
        $setting = Setting::first() ?? Setting::create([]);
        return view('auth.student-login', compact('setting'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'nis' => 'required|string',
            'token' => 'required|string',
        ]);

        $student = Student::where('nis', $credentials['nis'])->first();

        if (!$student || $student->token !== $credentials['token']) {
            return back()->with('error', 'NIS atau Token salah.');
        }

        if ($student->has_voted) {
            return back()->with('error', 'Akun ini sudah digunakan untuk memberikan suara. Hak pilih hanya berlaku satu kali.');
        }

        Auth::guard('student')->login($student);
        return redirect()->route('vote.index');
    }

    public function logout()
    {
        Auth::guard('student')->logout();
        return redirect()->route('student.login');
    }
}