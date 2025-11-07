<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Quote;
use App\Models\Question;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class QuoteController extends Controller
{
    /**
     * Menampilkan daftar semua Kutipan (Quote) dan informasi ringkas.
     */
    public function index(): View
    {
        $quotes = Quote::with('admin')
            ->withCount(['questions', 'submissions'])
            ->latest()
            ->paginate(10);

        return view('admin.index', compact('quotes'));
    }

    /**
     * Form create
     */
    public function create(): View
    {
        return view('admin.create');
    }

    /**
     * Simpan Quote dan Question baru
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'novel_source' => 'nullable|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'question_text' => 'required|string',
            'points_value' => 'required|integer|min:1',
        ]);

        // Upload gambar jika ada
        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('quotes', 'public')
            : null;

        // Buat Quote
        $quote = Quote::create([
            'admin_id' => Auth::id(),
            'title' => $validated['title'],
            'novel_source' => $validated['novel_source'] ?? null,
            'content' => $validated['content'],
            'image' => $imagePath,
        ]);

        // Buat Question terkait
        Question::create([
            'quote_id' => $quote->id,
            'question_text' => $validated['question_text'],
            'points_value' => $validated['points_value'],
        ]);

        return redirect()->route('admin.quotes.index')
            ->with('success', 'Kutipan dan pertanyaan berhasil dibuat!');
    }

    /**
     * Menampilkan detail dari Quote + Question + Submissions
     */
    public function show($id): View
    {
        $quote = Quote::with('questions.submissions.user')->findOrFail($id);
        $question = $quote->questions->first();

        return view('admin.show', compact('quote', 'question'));
    }

    /**
     * Form edit Quote + Question
     */
    public function edit($id): View
    {
        $quote = Quote::with('questions')->findOrFail($id);
        $question = $quote->questions->first();

        return view('admin.edit', compact('quote', 'question'));
    }

    /**
     * Update Quote dan Question
     */
   public function update(Request $request, Quote $quote): RedirectResponse
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'novel_source' => 'nullable|string|max:255',
        'content' => 'required|string',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'question_text' => 'nullable|string',
        'points_value' => 'nullable|integer|min:1',
    ]);

    // Update data dasar
    $quote->title = $validated['title'];
    $quote->novel_source = $validated['novel_source'] ?? null;
    $quote->content = $validated['content'];

    // Update gambar jika ada
    if ($request->hasFile('image')) {
        if ($quote->image && file_exists(storage_path('app/public/' . $quote->image))) {
            unlink(storage_path('app/public/' . $quote->image));
        }
        $quote->image = $request->file('image')->store('quotes', 'public');
    }

    $quote->save();

    // Update pertanyaan (jika ada)
    $question = $quote->questions->first();
    if ($question) {
        $question->update([
            'question_text' => $validated['question_text'] ?? $question->question_text,
            'points_value' => $validated['points_value'] ?? $question->points_value,
        ]);
    }

    return redirect()->route('admin.quotes.index')->with('success', 'Data berhasil diperbarui!');
}

    /**
     * Hapus Quote dan relasi
     */
    public function destroy($id): RedirectResponse
    {
        $quote = Quote::findOrFail($id);

        if ($quote->image) {
            Storage::disk('public')->delete($quote->image);
        }

        $quote->delete();

        return redirect()->route('admin.quotes.index')->with('success', 'Kutipan berhasil dihapus.');
    }
}
