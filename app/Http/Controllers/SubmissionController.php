<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Submission;
use App\Models\Question;
use Illuminate\Support\Facades\Auth;

class SubmissionController extends Controller
{

    public function index()
{
    $submissions = Submission::with('user', 'quote')->orderBy('created_at', 'desc')->get();
    return view('admin.submissions.index', compact('submissions'));
}

public function score(Request $request, $id)
{
    $request->validate([
        'points_awarded' => 'required|integer|min:0',
    ]);

    $submission = Submission::findOrFail($id);
    $submission->update([
        'points_awarded' => $request->points_awarded,
        'is_reviewed' => true,
    ]);

    // Tambahkan poin ke user
    $user = $submission->user;
    $user->increment('points', $request->points_awarded);

    return redirect()->back()->with('success', 'Poin berhasil diberikan kepada ' . $user->name);
}

  public function store(Request $request)
{
    $request->validate([
        'quote_id' => 'required|exists:quotes,id',
        'answer_text' => 'required|string',
    ]);

    $submission = Submission::create([
        'user_id' => auth()->id(),
        'quote_id' => $request->quote_id,
        'answer_text' => $request->answer_text,
        'points_awarded' => 0,
        'is_reviewed' => false,
    ]);

    return redirect()->back()->with('success', 'Jawaban berhasil dikirim! Menunggu penilaian dari admin.');
}

}
