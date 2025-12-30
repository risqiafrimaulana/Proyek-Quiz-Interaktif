<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Subject;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuizController extends Controller
{
    public function start(Subject $subject, Quiz $quiz)
    {
        // Cek apakah user sudah pernah attempt quiz ini yang belum selesai (masih dalam progress)
        $existingAttempt = QuizAttempt::where('user_id', auth()->id())
            ->where('quiz_id', $quiz->id)
            ->whereNull('completed_at') // Hanya yang belum selesai
            ->first();
        
        if ($existingAttempt) {
            // Lanjutkan attempt yang belum selesai
            return redirect()->route('quiz.take', [
                'subject' => $subject->id,
                'quiz' => $quiz->id,
                'attempt' => $existingAttempt->id
            ])->with('info', 'Melanjutkan quiz yang sedang dikerjakan.');
        }
        
        // Buat attempt baru (user bisa mengulang quiz yang sudah selesai)
        $attempt = QuizAttempt::create([
            'user_id' => auth()->id(),
            'quiz_id' => $quiz->id,
            'started_at' => now(),
            'score' => 0
        ]);
        
        return redirect()->route('quiz.take', [
            'subject' => $subject->id,
            'quiz' => $quiz->id,
            'attempt' => $attempt->id
        ]);
    }

    public function take(Subject $subject, Quiz $quiz, QuizAttempt $attempt)
    {
        // Validasi attempt milik user yang login
        if ($attempt->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }
        
        // Cek apakah quiz sudah completed
        if ($attempt->completed_at) {
            return redirect()->route('quiz.review', $attempt)
                ->with('info', 'Quiz ini sudah selesai dikerjakan.');
        }
        
        // Load questions - options sudah auto-decoded dari JSON karena cast 'array'
        $quiz->load(['questions' => function($query) {
            $query->orderBy('order');
        }]);
        
        // Decode options jika masih string (fallback)
        foreach ($quiz->questions as $question) {
            if (is_string($question->options)) {
                $question->options = json_decode($question->options, true);
            }
        }
        
        // Load jawaban yang sudah disimpan
        $savedAnswers = $attempt->answers()
            ->pluck('user_answer', 'question_id')
            ->toArray();
        
        return view('quiz.take', compact('subject', 'quiz', 'attempt', 'savedAnswers'));
    }

    public function saveAnswer(Request $request, QuizAttempt $attempt)
    {
        // Validasi
        if ($attempt->user_id !== auth()->id() || $attempt->completed_at) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'question_id' => 'required|exists:questions,id',
            'user_answer' => 'nullable|string|max:1' // A, B, C, atau D
        ]);

        // Simpan atau update jawaban
        if (!empty($validated['user_answer'])) {
            $attempt->answers()->updateOrCreate(
                ['question_id' => $validated['question_id']],
                ['user_answer' => strtoupper($validated['user_answer'])]
            );
        } else {
            // Hapus jawaban jika user_answer null (user menghapus jawaban)
            $attempt->answers()
                ->where('question_id', $validated['question_id'])
                ->delete();
        }

        return response()->json(['success' => true]);
    }

    public function submit(Request $request, QuizAttempt $attempt)
    {
        // Validasi
        if ($attempt->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }
        
        // Cek apakah sudah completed sebelumnya
        if ($attempt->completed_at) {
            return redirect()
                ->route('quiz.review', $attempt)
                ->with('info', 'Quiz ini sudah selesai dikerjakan sebelumnya.');
        }
        
        try {
            // Load quiz dengan questions
            $quiz = $attempt->quiz()->with('questions')->first();
            $correctCount = 0;
            $totalPoints = 0;
            
            // Hitung jawaban yang benar
            foreach ($attempt->answers as $answer) {
                $question = $quiz->questions->find($answer->question_id);
                if (!$question) continue;
                
                // Cek apakah jawaban user benar
                $isCorrect = strtoupper($answer->user_answer) === strtoupper($question->correct_answer);
                
                if ($isCorrect) {
                    $correctCount++;
                    $pointsEarned = $question->points ?? 10;
                    $totalPoints += $pointsEarned;
                }
                
                // Update answer
                $answer->is_correct = $isCorrect;
                $answer->points_earned = $isCorrect ? ($question->points ?? 10) : 0;
                $answer->save();
            }
            
            // Hitung skor (persentase)
            $totalQuestions = $quiz->questions->count();
            $score = $totalQuestions > 0 ? ($correctCount / $totalQuestions) * 100 : 0;
            
            // Update attempt - PENTING: Set completed_at
            $attempt->completed_at = now();
            $attempt->score = round($score, 2);
            $attempt->save();
            
            // Verify update berhasil
            $attempt->refresh();
            
            if (!$attempt->completed_at) {
                throw new \Exception('Gagal menyimpan completed_at');
            }
            
            // Create notification
            $isPassed = $score >= $quiz->passing_score;
            auth()->user()->notifications()->create([
                'type' => 'quiz_completed',
                'data' => [
                    'title' => $isPassed ? '🎉 Quiz Selesai - Lulus!' : '📝 Quiz Selesai',
                    'message' => "Anda telah menyelesaikan quiz \"{$quiz->title}\" dengan skor {$score}%. " . ($isPassed ? 'Selamat!' : 'Tetap semangat!'),
                    'url' => route('quiz.review', $attempt),
                    'quiz_title' => $quiz->title,
                    'score' => $score,
                    'passed' => $isPassed
                ],
                'is_read' => false
            ]);
            
            return redirect()
                ->route('quiz.review', $attempt)
                ->with('success', "Quiz selesai! Skor Anda: " . round($score, 2) . "% ($correctCount/$totalQuestions benar)");
                
        } catch (\Exception $e) {
            \Log::error('Quiz submit error: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat menyimpan jawaban: ' . $e->getMessage());
        }
    }

    public function review(QuizAttempt $attempt)
    {
        if ($attempt->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }
        
        $attempt->load([
            'quiz.subject',
            'quiz.questions' => function($query) {
                $query->orderBy('order');
            },
            'answers'
        ]);
        
        // Decode options jika masih string (fallback)
        foreach ($attempt->quiz->questions as $question) {
            if (is_string($question->options)) {
                $question->options = json_decode($question->options, true);
            }
        }
        
        return view('quiz.review', compact('attempt'));
    }
}