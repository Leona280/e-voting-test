<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use Illuminate\Http\Request;

class AdminCandidateController extends Controller
{
    public function index()
    {
        $mpkCandidates = Candidate::where('type', 'mpk')->orderBy('number')->get();
        $osisCandidates = Candidate::where('type', 'osis')->orderBy('number')->get();
        
        return view('admin.candidates.index', compact('mpkCandidates', 'osisCandidates'));
    }

    public function create()
    {
        return view('admin.candidates.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:osis,mpk',
            'number' => 'required|integer',
            'chairman_name' => 'required|string',
            'vice_name' => 'required|string',
            'slogan' => 'required|string',
            'vision' => 'required|string',
            'mission' => 'required|string',
            'programs' => 'required|string',
            'photo' => 'nullable|image',
        ]);

        // Ubah program kerja jadi array
        $validated['programs'] = array_map('trim', explode("\n", $validated['programs']));

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('candidates', 'public');
        }

        Candidate::create($validated);

        return redirect()->route('candidates.index')->with('success', 'Kandidat berhasil ditambahkan!');
    }

    // Lanjutan: edit, update, destroy...
    public function edit($id)
    {
        $candidate = Candidate::findOrFail($id);
        return view('admin.candidates.edit', compact('candidate'));
    }

    public function update(Request $request, $id)
    {
        $candidate = Candidate::findOrFail($id);
        
        $validated = $request->validate([
            'type' => 'required|in:osis,mpk',
            'number' => 'required|integer',
            'chairman_name' => 'required|string',
            'vice_name' => 'required|string',
            'slogan' => 'required|string',
            'vision' => 'required|string',
            'mission' => 'required|string',
            'programs' => 'required|string',
            'photo' => 'nullable|image',
        ]);

        $validated['programs'] = array_map('trim', explode("\n", $validated['programs']));

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('candidates', 'public');
        }

        $candidate->update($validated);

        return redirect()->route('candidates.index')->with('success', 'Kandidat diperbarui!');
    }

    public function destroy($id)
    {
        Candidate::findOrFail($id)->delete();
        return redirect()->route('candidates.index')->with('success', 'Kandidat dihapus!');
    }
}