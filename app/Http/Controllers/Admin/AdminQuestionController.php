<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\Request;

class AdminQuestionController extends Controller
{
    public function index(Quiz $quiz)
    {
        $questions = $quiz->questions()->orderBy('order')->get();
        return view('admin.questions.index', compact('quiz', 'questions'));
    }

    public function create(Quiz $quiz)
    {
        return view('admin.questions.create', compact('quiz'));
    }

    public function store(Request $request, Quiz $quiz)
    {
        $validated = $request->validate([
            'question' => 'required|string',
            'option_a' => 'required|string',
            'option_b' => 'required|string',
            'option_c' => 'required|string',
            'option_d' => 'required|string',
            'correct_answer' => 'required|in:A,B,C,D',
            'explanation' => 'nullable|string',
            'points' => 'required|integer|min:1',
            'order' => 'nullable|integer',
        ]);

        $options = [
            'A' => $validated['option_a'],
            'B' => $validated['option_b'],
            'C' => $validated['option_c'],
            'D' => $validated['option_d'],
        ];

        Question::create([
            'quiz_id' => $quiz->id,
            'question' => $validated['question'],
            'options' => $options,
            'correct_answer' => $validated['correct_answer'],
            'explanation' => $validated['explanation'],
            'points' => $validated['points'],
            'order' => $validated['order'] ?? 0,
        ]);

        return redirect()->route('admin.questions.index', $quiz)
            ->with('success', 'Soal berhasil ditambahkan');
    }

    public function edit(Question $question)
    {
        return view('admin.questions.edit', compact('question'));
    }

    public function update(Request $request, Question $question)
    {
        $validated = $request->validate([
            'question' => 'required|string',
            'option_a' => 'required|string',
            'option_b' => 'required|string',
            'option_c' => 'required|string',
            'option_d' => 'required|string',
            'correct_answer' => 'required|in:A,B,C,D',
            'explanation' => 'nullable|string',
            'points' => 'required|integer|min:1',
            'order' => 'nullable|integer',
        ]);

        $options = [
            'A' => $validated['option_a'],
            'B' => $validated['option_b'],
            'C' => $validated['option_c'],
            'D' => $validated['option_d'],
        ];

        $question->update([
            'question' => $validated['question'],
            'options' => $options,
            'correct_answer' => $validated['correct_answer'],
            'explanation' => $validated['explanation'],
            'points' => $validated['points'],
            'order' => $validated['order'] ?? $question->order,
        ]);

        return redirect()->route('admin.questions.index', $question->quiz)
            ->with('success', 'Soal berhasil diupdate');
    }

    public function destroy(Question $question)
    {
        $quiz = $question->quiz;
        $question->delete();
        
        return redirect()->route('admin.questions.index', $quiz)
            ->with('success', 'Soal berhasil dihapus');
    }
}