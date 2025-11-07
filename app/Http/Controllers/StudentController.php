<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use App\Models\Question;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function show(Quote $quote)
    {
        $quote->load('questions');
        return view('student.read', compact('quote'));
    }

    public function storeAnswer(Request $request, Question $question)
    {
        $request->validate([
            'answer' => 'required|string',
        ]);

        Submission::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'question_id' => $question->id,
            ],
            [
                'answer' => $request->answer,
                'points_earned' => 0, // nanti bisa otomatis dinilai
            ]
        );

        return back()->with('success', 'Jawaban kamu sudah dikirim!');
    }
}

