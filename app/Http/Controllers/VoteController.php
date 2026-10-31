<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Vote;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VoteController extends Controller
{
    public function index()
    {
        $setting = Setting::first() ?? Setting::create([]);
        
        // ✅ Perbaiki cara ambil kandidat
        $mpkCandidates = Candidate::where('type', 'mpk')->orderBy('number')->get();
        $osisCandidates = Candidate::where('type', 'osis')->orderBy('number')->get();

        return view('voting.index', compact('setting', 'osisCandidates', 'mpkCandidates'));
    }

    public function store(Request $request)
    {
        $student = Auth::guard('student')->user();

        if ($student->has_voted) {
            abort(403, 'Sudah memilih.');
        }

        $validated = $request->validate([
            'osis_candidate_id' => 'required|exists:candidates,id',
            'mpk_candidate_id' => 'required|exists:candidates,id',
        ]);

        DB::transaction(function () use ($student, $validated) {
            Vote::create([
                'student_id' => $student->id,
                'osis_candidate_id' => $validated['osis_candidate_id'],
                'mpk_candidate_id' => $validated['mpk_candidate_id'],
                'voted_at' => now(),
            ]);

            $student->update([
                'has_voted' => true,
                'voted_at' => now(),
            ]);
        });

        Auth::guard('student')->logout();
        return redirect()->route('vote.success');
    }

    public function success()
    {
        $setting = Setting::first() ?? Setting::create([]);
        return view('voting.success', compact('setting'));
    }
}