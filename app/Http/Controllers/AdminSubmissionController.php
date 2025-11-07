<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use App\Models\User;
use Illuminate\Http\Request;

class AdminSubmissionController extends Controller
{
    public function index()
    {
        $submissions = Submission::with('user', 'quote')->get();
        return view('admin.submissions.index', compact('submissions'));
    }

    public function score(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'points' => 'required|integer|min:0',
        ]);

        // Cari submission
        $submission = Submission::findOrFail($id);

        // Simpan nilai di submission
        $submission->points_awarded = $request->points;
        $submission->is_reviewed = true;
        $submission->save();

        // Tambahkan poin ke user
        $user = User::find($submission->user_id);
        if ($user) {
            $user->increment('points', $request->points);
            $user->increment('total_points', $request->points);
        }

        return redirect()->back()->with('success', '✅ Poin berhasil diberikan kepada ' . $user->name);
    }
}
