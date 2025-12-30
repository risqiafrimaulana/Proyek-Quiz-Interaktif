@extends('layouts.app')

@section('title', $subject->name)

@section('content')
<div class="max-h-screen overflow-hidden">
    <!-- Header with Back Button -->
    <div class="mb-6">
        <div class="flex items-center gap-4">
            <a href="{{ route('subjects.index') }}" class="p-2 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition group">
                <svg class="w-6 h-6 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            
            <!-- Subject Icon & Info -->
            <div class="flex items-center gap-4 flex-1">
                <div class="w-16 h-16 rounded-2xl flex items-center justify-center text-3xl shadow-lg" style="background-color: {{ $subject->color ?? '#8B5CF6' }}20">
                    {{ $subject->icon ?? '📚' }}
                </div>
                <div class="flex-1">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $subject->name }}</h1>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ $subject->description }}</p>
                </div>
                <div class="hidden md:block">
                    <span class="px-4 py-2 rounded-full text-sm font-bold shadow-sm" style="background-color: {{ $subject->color ?? '#8B5CF6' }}15; color: {{ $subject->color ?? '#8B5CF6' }}">
                        {{ count($quizzes) }} Quiz Tersedia
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quiz Cards -->
    @if($quizzes && count($quizzes) > 0)
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3 max-h-[calc(100vh-14rem)] overflow-y-auto pb-4">
        @foreach($quizzes as $quiz)
        <div class="group relative">
            <!-- Quiz Card -->
            <div class="relative bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 hover:shadow-xl transition-all transform hover:-translate-y-1 overflow-hidden">
                
                <!-- Gradient Top Border -->
                <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r" style="background: linear-gradient(135deg, {{ $subject->color ?? '#8B5CF6' }} 0%, {{ $subject->color ?? '#3B82F6' }} 100%)"></div>
                
                <!-- Quiz Number Badge -->
                <div class="absolute top-4 right-4">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold shadow-lg" style="background-color: {{ $subject->color ?? '#8B5CF6' }}; color: white;">
                        #{{ $loop->iteration }}
                    </div>
                </div>
                
                <!-- Quiz Title & Description -->
                <div class="mb-4 pr-12">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2 line-clamp-2">{{ $quiz->title }}</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 line-clamp-3">{{ $quiz->description }}</p>
                </div>
                
                <!-- Quiz Info -->
                <div class="flex items-center gap-4 mb-4 text-sm">
                    <div class="flex items-center gap-2 text-gray-600 dark:text-gray-400">
                        <svg class="w-5 h-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                        </svg>
                        <span class="font-semibold">{{ $quiz->duration }} menit</span>
                    </div>
                    <div class="flex items-center gap-2 text-gray-600 dark:text-gray-400">
                        <svg class="w-5 h-5 text-purple-500" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"/>
                        </svg>
                        <span class="font-semibold">{{ $quiz->questions_count ?? 0 }} soal</span>
                    </div>
                </div>

                <!-- Difficulty Badge -->
                @php
                    $difficulty = $quiz->difficulty ?? 'medium';
                    $difficultyColors = [
                        'easy' => ['bg' => 'bg-green-100 dark:bg-green-900/30', 'text' => 'text-green-700 dark:text-green-400', 'label' => 'Mudah'],
                        'medium' => ['bg' => 'bg-yellow-100 dark:bg-yellow-900/30', 'text' => 'text-yellow-700 dark:text-yellow-400', 'label' => 'Sedang'],
                        'hard' => ['bg' => 'bg-red-100 dark:bg-red-900/30', 'text' => 'text-red-700 dark:text-red-400', 'label' => 'Sulit']
                    ];
                    $diffColor = $difficultyColors[$difficulty] ?? $difficultyColors['medium'];
                @endphp
                <div class="mb-4">
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-bold {{ $diffColor['bg'] }} {{ $diffColor['text'] }}">
                        {{ $diffColor['label'] }}
                    </span>
                </div>
                
                <!-- Start Quiz Button -->
                <form action="{{ route('quiz.start', ['subject' => $subject->id, 'quiz' => $quiz->id]) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full py-3 rounded-xl font-bold text-white transition-all flex items-center justify-center gap-2 shadow-lg group/btn" style="background: linear-gradient(135deg, {{ $subject->color ?? '#8B5CF6' }} 0%, {{ $subject->color ?? '#3B82F6' }} 100%)">
                        <svg class="w-5 h-5 transform group-hover/btn:rotate-12 transition-transform" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"/>
                        </svg>
                        Mulai Quiz
                        <svg class="w-5 h-5 transform group-hover/btn:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </button>
                </form>

                <!-- Hover Glow Effect -->
                <div class="absolute inset-0 bg-gradient-to-br opacity-0 group-hover:opacity-5 transition-opacity pointer-events-none rounded-2xl" style="background: linear-gradient(135deg, {{ $subject->color ?? '#8B5CF6' }} 0%, {{ $subject->color ?? '#3B82F6' }} 100%)"></div>
            </div>

            <!-- User's Best Score (if available) -->
            @if(isset($quiz->user_best_score))
            <div class="absolute -top-2 -right-2 bg-gradient-to-r from-yellow-400 to-orange-400 text-white px-3 py-1 rounded-full text-xs font-bold shadow-lg flex items-center gap-1 z-10">
                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
                Best: {{ $quiz->user_best_score }}
            </div>
            @endif
        </div>
        @endforeach
    </div>
    @else
    <!-- Empty State -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-12 text-center">
        <div class="max-w-sm mx-auto">
            <svg class="w-24 h-24 mx-auto mb-4 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Belum Ada Quiz</h3>
            <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">Quiz untuk {{ $subject->name }} sedang dalam persiapan.</p>
            <a href="{{ route('subjects.index') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-purple-600 to-blue-600 text-white font-semibold rounded-xl hover:from-purple-700 hover:to-blue-700 transition shadow-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Mata Pelajaran
            </a>
        </div>
    </div>
    @endif
</div>

@push('styles')
<style>
    /* Custom scrollbar */
    .overflow-y-auto::-webkit-scrollbar {
        width: 6px;
    }
    .overflow-y-auto::-webkit-scrollbar-track {
        background: transparent;
    }
    .overflow-y-auto::-webkit-scrollbar-thumb {
        background: #d1d5db;
        border-radius: 3px;
    }
    .dark .overflow-y-auto::-webkit-scrollbar-thumb {
        background: #4b5563;
    }
    
    /* Line clamp */
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endpush
@endsection