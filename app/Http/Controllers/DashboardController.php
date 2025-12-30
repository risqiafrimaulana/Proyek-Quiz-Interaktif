<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Hitung statistik user
        $totalAttempts = QuizAttempt::where('user_id', $user->id)->count();
        
        $completedQuizzes = QuizAttempt::where('user_id', $user->id)
            ->whereNotNull('completed_at')
            ->count();
        
        $averageScore = QuizAttempt::where('user_id', $user->id)
            ->whereNotNull('completed_at')
            ->avg('score');
        
        // Hitung berapa mata pelajaran yang sudah pernah dikerjakan
        $subjectsStudied = QuizAttempt::where('user_id', $user->id)
            ->whereNotNull('completed_at')
            ->join('quizzes', 'quiz_attempts.quiz_id', '=', 'quizzes.id')
            ->distinct('quizzes.subject_id')
            ->count('quizzes.subject_id');
        
        $stats = [
            'total_attempts' => $totalAttempts,
            'completed_quizzes' => $completedQuizzes,
            'average_score' => round($averageScore ?? 0, 1),
            'subjects_studied' => $subjectsStudied,
        ];

        // Ambil 5 quiz attempt terakhir
        $recentAttempts = QuizAttempt::where('user_id', $user->id)
            ->whereNotNull('completed_at')
            ->with(['quiz.subject'])
            ->orderBy('completed_at', 'desc')
            ->take(5)
            ->get();
        
        // Ambil daftar subjects
        try {
            $subjects = Subject::where('is_active', true)
                ->withCount('quizzes')
                ->orderBy('order')
                ->take(6)
                ->get();
        } catch (\Exception $e) {
            $subjects = Subject::where('is_active', true)
                ->orderBy('order')
                ->take(6)
                ->get();
        }

        return view('dashboard', compact('stats', 'recentAttempts', 'subjects'));
    }

    public function profile()
    {
        return view('profile');
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . auth()->id(),
        ]);

        auth()->user()->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return redirect()->route('profile')->with('success', 'Profil berhasil diperbarui');
    }
}