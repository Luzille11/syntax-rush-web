<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuestionController extends Controller
{
    // =========================================================
    // 1. SOAL SUSUN SPOK (question_type = 'spok')
    // =========================================================
    public function indexSpok(Request $request)
    {
        $search = $request->input('search');

        $questions = Question::where('question_type', 'spok')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('subjek', 'like', "%{$search}%")
                      ->orWhere('predikat', 'like', "%{$search}%")
                      ->orWhere('objek', 'like', "%{$search}%")
                      ->orWhere('keterangan', 'like', "%{$search}%")
                      ->orWhere('level_number', 'like', "%{$search}%");
                });
            })
            ->orderBy('level_number')
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('admin.question_spok', compact('questions', 'search'));
    }

    public function storeSpok(Request $request)
    {
        $validated = $request->validate([
            'level_number' => 'required|integer|min:1',
            'difficulty' => 'required|in:Mudah,Sedang,Sulit',
            'subjek' => 'required|string|max:255',
            'predikat' => 'required|string|max:255',
            'objek' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $kalimatUtuh = trim(implode(' ', array_filter([
            $validated['subjek'],
            $validated['predikat'],
            $validated['objek'] ?? '',
            $validated['keterangan'] ?? '',
        ])));

        Question::create([
            'level_number' => $validated['level_number'],
            'category' => 'spok',
            'question_type' => 'spok',
            'difficulty' => $validated['difficulty'],
            'subjek' => $validated['subjek'],
            'predikat' => $validated['predikat'],
            'objek' => $validated['objek'] ?? null,
            'keterangan' => $validated['keterangan'] ?? null,
            'question_text' => 'Susunlah kata berikut menjadi kalimat SPOK yang tepat!',
            'correct_answer' => $kalimatUtuh,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('admin.questions.spok')->with('success', 'Soal SPOK berhasil ditambahkan.');
    }

    public function updateSpok(Request $request, Question $question)
    {
        $validated = $request->validate([
            'level_number' => 'required|integer|min:1',
            'difficulty' => 'required|in:easy,medium,hard',
            'subjek' => 'required|string|max:255',
            'predikat' => 'required|string|max:255',
            'objek' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $kalimatUtuh = trim(implode(' ', array_filter([
            $validated['subjek'],
            $validated['predikat'],
            $validated['objek'] ?? '',
            $validated['keterangan'] ?? '',
        ])));

        $question->update([
            'level_number' => $validated['level_number'],
            'difficulty' => $validated['difficulty'],
            'subjek' => $validated['subjek'],
            'predikat' => $validated['predikat'],
            'objek' => $validated['objek'] ?? null,
            'keterangan' => $validated['keterangan'] ?? null,
            'correct_answer' => $kalimatUtuh,
        ]);

        return redirect()->route('admin.questions.spok')->with('success', 'Soal SPOK berhasil diperbarui.');
    }

    // =========================================================
    // 2. SOAL MEMBACA & PILIHAN GANDA (question_type = 'reading')
    // =========================================================
    public function indexReading(Request $request)
    {
        $search = $request->input('search');

        $questions = Question::where('question_type', 'reading')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('reading_passage', 'like', "%{$search}%")
                      ->orWhere('question_text', 'like', "%{$search}%")
                      ->orWhere('category', 'like', "%{$search}%")
                      ->orWhere('correct_answer', 'like', "%{$search}%");
                });
            })
            ->orderBy('level_number')
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('admin.question_reading', compact('questions', 'search'));
    }

    public function storeReading(Request $request)
    {
        $validated = $request->validate([
            'level_number' => 'required|integer|min:1',
            'category' => 'required|string|max:100',
            'difficulty' => 'required|in:Mudah,Sedang,Sulit',
            'reading_passage' => 'required|string',
            'question_text' => 'required|string',
            'option_a' => 'required|string|max:255',
            'option_b' => 'required|string|max:255',
            'option_c' => 'required|string|max:255',
            'option_d' => 'required|string|max:255',
            'correct_answer' => 'required|string|max:255',
        ]);

        $options = [
            'A' => $validated['option_a'],
            'B' => $validated['option_b'],
            'C' => $validated['option_c'],
            'D' => $validated['option_d'],
        ];

        Question::create([
            'level_number' => $validated['level_number'],
            'category' => $validated['category'],
            'question_type' => 'reading',
            'difficulty' => $validated['difficulty'],
            'reading_passage' => $validated['reading_passage'],
            'question_text' => $validated['question_text'],
            'option_json' => $options,
            'correct_answer' => $validated['correct_answer'],
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('admin.questions.reading')->with('success', 'Soal Membaca berhasil ditambahkan.');
    }

    public function updateReading(Request $request, Question $question)
    {
        $validated = $request->validate([
            'level_number' => 'required|integer|min:1',
            'category' => 'required|string|max:100',
            'difficulty' => 'required|in:Mudah,Sedang,Sulit',
            'reading_passage' => 'required|string',
            'question_text' => 'required|string',
            'option_a' => 'required|string|max:255',
            'option_b' => 'required|string|max:255',
            'option_c' => 'required|string|max:255',
            'option_d' => 'required|string|max:255',
            'correct_answer' => 'required|string|max:255',
        ]);

        $options = [
            'A' => $validated['option_a'],
            'B' => $validated['option_b'],
            'C' => $validated['option_c'],
            'D' => $validated['option_d'],
        ];

        $question->update([
            'level_number' => $validated['level_number'],
            'category' => $validated['category'],
            'difficulty' => $validated['difficulty'],
            'reading_passage' => $validated['reading_passage'],
            'question_text' => $validated['question_text'],
            'option_json' => $options,
            'correct_answer' => $validated['correct_answer'],
        ]);

        return redirect()->route('admin.questions.reading')->with('success', 'Soal Membaca berhasil diperbarui.');
    }

    // =========================================================
    // 3. SOAL MENULIS ESAI (question_type = 'essay')
    // =========================================================
    public function indexEssay(Request $request)
    {
        $search = $request->input('search');

        $questions = Question::where('question_type', 'essay')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('question_text', 'like', "%{$search}%")
                      ->orWhere('category', 'like', "%{$search}%")
                      ->orWhere('correct_answer', 'like', "%{$search}%");
                });
            })
            ->orderBy('level_number')
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('admin.question_essay', compact('questions', 'search'));
    }

    public function storeEssay(Request $request)
    {
        $validated = $request->validate([
            'level_number' => 'required|integer|min:1',
            'category' => 'required|string|max:100',
            'difficulty' => 'required|in:Mudah,Sedang,Sulit',
            'reading_passage' => 'nullable|string',
            'question_text' => 'required|string',
            'correct_answer' => 'required|string',
        ]);

        Question::create([
            'level_number' => $validated['level_number'],
            'category' => $validated['category'],
            'question_type' => 'essay',
            'difficulty' => $validated['difficulty'],
            'reading_passage' => $validated['reading_passage'] ?? null,
            'question_text' => $validated['question_text'],
            'correct_answer' => $validated['correct_answer'],
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('admin.questions.essay')->with('success', 'Soal Menulis Esai berhasil ditambahkan.');
    }

    public function updateEssay(Request $request, Question $question)
    {
        $validated = $request->validate([
            'level_number' => 'required|integer|min:1',
            'category' => 'required|string|max:100',
            'difficulty' => 'required|in:Mudah,Sedang,Sulit',
            'reading_passage' => 'nullable|string',
            'question_text' => 'required|string',
            'correct_answer' => 'required|string',
        ]);

        $question->update([
            'level_number' => $validated['level_number'],
            'category' => $validated['category'],
            'difficulty' => $validated['difficulty'],
            'reading_passage' => $validated['reading_passage'] ?? null,
            'question_text' => $validated['question_text'],
            'correct_answer' => $validated['correct_answer'],
        ]);

        return redirect()->route('admin.questions.essay')->with('success', 'Soal Menulis Esai berhasil diperbarui.');
    }

    // =========================================================
    // 4. HAPUS SOAL (BERLAKU UNTUK SEMUA TIPE SOAL)
    // =========================================================
    public function destroy(Question $question)
    {
        $type = $question->question_type;
        $question->delete();

        $routeName = match ($type) {
            'reading' => 'admin.questions.reading',
            'essay' => 'admin.questions.essay',
            default => 'admin.questions.spok',
        };

        return redirect()->route($routeName)->with('success', 'Soal berhasil dihapus dari database.');
    }
}