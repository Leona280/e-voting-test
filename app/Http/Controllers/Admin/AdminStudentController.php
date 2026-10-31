<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\StudentsImport;

class AdminStudentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $students = Student::latest()->paginate(5);
        return view('admin.students.index', compact('students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis'   => 'required|string|unique:students,nis',
            'name'  => 'required|string|max:255',
            'class' => 'nullable|string|max:50',
        ]);

        $validated['token'] = $this->generateUniqueToken();
        Student::create($validated);

        return redirect()->route('admin.students.index')
            ->with('success', 'Siswa berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('admin.students.index')
            ->with('success', 'Siswa berhasil dihapus!');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv'
        ]);

        Excel::import(new StudentsImport, $request->file('file'));

        return redirect()->back()->with('success', 'Import data siswa berhasil!');
    }

    private function generateUniqueToken(): string
    {
        do {
            $token = substr(md5(uniqid(mt_rand(), true)), 0, 12);
        } while (Student::where('token', $token)->exists());

        return $token;
    }
}