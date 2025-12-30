<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::withCount('quizzes')->get();

        return view('subjects.index', compact('subjects'));
    }

    public function show(Subject $subject)
    {
        // Load quizzes dengan jumlah questions
        $subject->load([
            'quizzes' => function ($query) {
                $query->withCount('questions');
            }
        ]);

        // Ambil quizzes sebagai variabel terpisah
        $quizzes = $subject->quizzes;

        return view('subjects.show', compact('subject', 'quizzes'));
    }
}