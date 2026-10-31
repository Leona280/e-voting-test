<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Candidate;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents = Student::count();
        $votedStudents = Student::where('has_voted', true)->count();
        $notVoted = $totalStudents - $votedStudents; // ← ganti jadi $notVoted

        // Bagian kandidat aman sekarang
        try {
            $mpkResults = Candidate::where('position', 'mpk')->get();
            $osisResults = Candidate::where('position', 'osis')->get();
        } catch (\Exception $e) {
            $mpkResults = collect([]);
            $osisResults = collect([]);
        }

        return view('admin.dashboard', compact(
            'totalStudents',
            'votedStudents',
            'notVoted', // ← sesuaikan nama variabelnya
            'mpkResults',
            'osisResults'
        ));
    }
}