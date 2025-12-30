<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\QuizAttempt;

class ActivityController extends Controller
{
    public function index()
    {
        $attempts = QuizAttempt::where('user_id', auth()->id())
            ->whereNotNull('completed_at')
            ->with(['quiz.subject'])
            ->orderBy('completed_at', 'desc')
            ->paginate(10);
        
        return view('activity.index', compact('attempts'));
    }
}