@extends('layouts.app')

@section('title', 'Review: ' . $attempt->quiz->title)

@section('content')
<div class="max-w-6xl mx-auto px-4">
    
    <!-- Score Result Card with Animation -->
    <div class="relative overflow-hidden bg-gradient-to-br from-white to-gray-50 dark:from-gray-800 dark:to-gray-900 rounded-3xl shadow-2xl p-8 mb-8 border-2 {{ $attempt->score >= $attempt->quiz->passing_score ? 'border-green-500' : 'border-red-500' }}">
        
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-5">
            <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-purple-400 to-blue-400 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-gradient-to-tr from-blue-400 to-purple-400 rounded-full blur-3xl"></div>
        </div>

        <!-- Confetti Container (for success) -->
        @if($attempt->score >= $attempt->quiz->passing_score)
        <div id="confetti-container" class="absolute inset-0 pointer-events-none overflow-hidden"></div>
        @endif
        
        <div class="relative text-center">
            <!-- Icon Badge with Animation -->
            <div class="inline-flex items-center justify-center w-24 h-24 rounded-full mb-6 {{ $attempt->score >= $attempt->quiz->passing_score ? 'bg-gradient-to-br from-green-400 to-emerald-500' : 'bg-gradient-to-br from-red-400 to-rose-500' }} shadow-2xl animate-bounce-slow">
                @if($attempt->score >= $attempt->quiz->passing_score)
                    <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                    </svg>
                @else
                    <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                @endif
            </div>
            
            <!-- Result Title -->
            <h1 class="text-4xl lg:text-5xl font-black mb-3 bg-gradient-to-r {{ $attempt->score >= $attempt->quiz->passing_score ? 'from-green-600 to-emerald-600' : 'from-red-600 to-rose-600' }} bg-clip-text text-transparent">
                {{ $attempt->score >= $attempt->quiz->passing_score ? '🎉 Selamat! Anda Lulus!' : '💪 Terus Berlatih!' }}
            </h1>
            
            <p class="text-lg text-gray-600 dark:text-gray-400 mb-6 font-semibold">{{ $attempt->quiz->title }}</p>
            
            <!-- Animated Score -->
            <div class="mb-4">
                <div id="score-display" class="text-7xl lg:text-8xl font-black {{ $attempt->score >= $attempt->quiz->passing_score ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }} mb-2" data-target="{{ number_format($attempt->score, 0) }}">
                    0
                </div>
                <div class="text-2xl font-bold text-gray-500 dark:text-gray-400">
                    Passing Score: {{ $attempt->quiz->passing_score }}%
                </div>
            </div>

            <!-- Motivational Message -->
            <div class="inline-block px-6 py-3 rounded-full {{ $attempt->score >= $attempt->quiz->passing_score ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400' : 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400' }} font-bold text-lg mb-6">
                @if($attempt->score >= $attempt->quiz->passing_score)
                    🏆 Kerja Bagus! Pertahankan!
                @else
                    💪 Jangan Menyerah! Coba Lagi!
                @endif
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="relative grid grid-cols-2 lg:grid-cols-4 gap-4 mt-8">
            <!-- Total Soal -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-lg border-2 border-gray-100 dark:border-gray-700 transform hover:scale-105 transition-all">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-500 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-3xl font-black text-gray-900 dark:text-white">
                            {{ $attempt->quiz->questions->count() }}
                        </div>
                        <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">Total Soal</div>
                    </div>
                </div>
            </div>
            
            <!-- Benar -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-lg border-2 border-green-200 dark:border-green-800 transform hover:scale-105 transition-all">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-10 h-10 bg-gradient-to-br from-green-400 to-emerald-500 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-3xl font-black text-green-600 dark:text-green-400">
                            {{ $attempt->answers->where('is_correct', true)->count() }}
                        </div>
                        <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">Benar</div>
                    </div>
                </div>
            </div>
            
            <!-- Salah -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-lg border-2 border-red-200 dark:border-red-800 transform hover:scale-105 transition-all">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-10 h-10 bg-gradient-to-br from-red-400 to-rose-500 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-3xl font-black text-red-600 dark:text-red-400">
                            {{ $attempt->answers->where('is_correct', false)->count() }}
                        </div>
                        <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">Salah</div>
                    </div>
                </div>
            </div>
            
            <!-- Tidak Dijawab -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-lg border-2 border-yellow-200 dark:border-yellow-800 transform hover:scale-105 transition-all">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-10 h-10 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-3xl font-black text-yellow-600 dark:text-yellow-400">
                            {{ $attempt->quiz->questions->count() - $attempt->answers->count() }}
                        </div>
                        <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">Tidak Dijawab</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="relative flex flex-col sm:flex-row justify-center gap-4 mt-8">
            <a href="{{ route('subjects.show', $attempt->quiz->subject_id) }}" 
               class="px-8 py-4 bg-gradient-to-r from-purple-600 to-blue-600 text-white rounded-xl hover:from-purple-700 hover:to-blue-700 transition-all font-bold shadow-lg transform hover:scale-105 flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                Kembali ke Daftar Quiz
            </a>
            <a href="{{ route('activity.index') }}" 
               class="px-8 py-4 border-3 border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition-all font-bold flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Lihat Riwayat
            </a>
        </div>
    </div>

    <!-- Pembahasan Soal Section -->
    <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-xl border-2 border-gray-100 dark:border-gray-700 p-8 mb-8">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 bg-gradient-to-br from-purple-600 to-blue-600 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <h2 class="text-3xl font-black text-gray-900 dark:text-white">Pembahasan Soal</h2>
        </div>
        
        <div class="space-y-6">
            @foreach($attempt->quiz->questions as $index => $question)
                @php
                    $userAnswer = $attempt->answers->where('question_id', $question->id)->first();
                    $isCorrect = $userAnswer && $userAnswer->is_correct;
                    $isAnswered = $userAnswer !== null;
                @endphp
                
                <!-- Question Card -->
                <div class="question-review-card border-3 {{ $isCorrect ? 'border-green-500 bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20' : ($isAnswered ? 'border-red-500 bg-gradient-to-br from-red-50 to-rose-50 dark:from-red-900/20 dark:to-rose-900/20' : 'border-yellow-500 bg-gradient-to-br from-yellow-50 to-orange-50 dark:from-yellow-900/20 dark:to-orange-900/20') }} rounded-2xl p-6 transform hover:scale-[1.01] transition-all">
                    
                    <!-- Question Header -->
                    <div class="flex items-start justify-between mb-5">
                        <div class="flex items-center gap-4">
                            <div class="flex-shrink-0 w-14 h-14 rounded-2xl {{ $isCorrect ? 'bg-gradient-to-br from-green-500 to-emerald-600' : ($isAnswered ? 'bg-gradient-to-br from-red-500 to-rose-600' : 'bg-gradient-to-br from-yellow-500 to-orange-600') }} text-white flex items-center justify-center font-black text-xl shadow-lg">
                                {{ $index + 1 }}
                            </div>
                            <div>
                                <div class="text-base font-black {{ $isCorrect ? 'text-green-700 dark:text-green-400' : ($isAnswered ? 'text-red-700 dark:text-red-400' : 'text-yellow-700 dark:text-yellow-400') }} flex items-center gap-2">
                                    @if($isCorrect)
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        Jawaban Benar
                                    @elseif($isAnswered)
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                        </svg>
                                        Jawaban Salah
                                    @else
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                        Tidak Dijawab
                                    @endif
                                </div>
                                <div class="text-xs text-gray-500 dark:text-gray-400 font-medium mt-1">
                                    Poin: {{ $question->points ?? 10 }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Question Text -->
                    <div class="mb-5 bg-white/50 dark:bg-gray-800/50 rounded-xl p-4 border border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white leading-relaxed">
                            {{ $question->question }}
                        </h3>
                    </div>

                    <!-- Answer Options -->
                    <div class="space-y-3 mb-5">
                        @foreach($question->options as $key => $option)
                            @php
                                $isUserAnswer = $userAnswer && strtoupper($userAnswer->user_answer) === strtoupper($key);
                                $isCorrectOption = strtoupper($question->correct_answer) === strtoupper($key);
                            @endphp
                            
                            <div class="flex items-start gap-4 p-4 rounded-xl transition-all {{ $isCorrectOption ? 'bg-green-100 dark:bg-green-900/40 border-2 border-green-500 shadow-lg' : ($isUserAnswer ? 'bg-red-100 dark:bg-red-900/40 border-2 border-red-500 shadow-lg' : 'bg-white dark:bg-gray-700 border-2 border-gray-200 dark:border-gray-600') }}">
                                <div class="flex-shrink-0 w-10 h-10 rounded-xl flex items-center justify-center font-black text-sm shadow-md
                                    {{ $isCorrectOption ? 'bg-gradient-to-br from-green-500 to-emerald-600 text-white' : ($isUserAnswer ? 'bg-gradient-to-br from-red-500 to-rose-600 text-white' : 'bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300') }}">
                                    {{ $key }}
                                </div>
                                <div class="flex-1">
                                    <div class="text-gray-900 dark:text-white font-semibold">{{ $option }}</div>
                                    @if($isCorrectOption)
                                        <div class="flex items-center gap-2 text-sm text-green-700 dark:text-green-400 font-bold mt-2">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                            Jawaban yang benar
                                        </div>
                                    @endif
                                    @if($isUserAnswer && !$isCorrect)
                                        <div class="flex items-center gap-2 text-sm text-red-700 dark:text-red-400 font-bold mt-2">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                            </svg>
                                            Jawaban Anda
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Explanation -->
                    @if($question->explanation)
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 border-l-4 border-blue-500 p-5 rounded-xl">
                        <div class="flex items-start gap-3">
                            <div class="flex-shrink-0 w-8 h-8 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <div class="font-black text-blue-900 dark:text-blue-300 mb-2 text-sm">💡 Pembahasan:</div>
                                <div class="text-blue-800 dark:text-blue-200 leading-relaxed">{{ $question->explanation }}</div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <!-- Bottom Action -->
    <div class="text-center pb-8">
        <a href="{{ route('dashboard') }}" 
           class="inline-flex items-center gap-3 px-8 py-4 bg-gray-700 dark:bg-gray-600 text-white rounded-xl hover:bg-gray-800 dark:hover:bg-gray-700 transition-all font-bold shadow-lg">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            Kembali ke Dashboard
        </a>
    </div>
</div>

@push('styles')
<style>
    @keyframes bounce-slow {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    .animate-bounce-slow {
        animation: bounce-slow 2s ease-in-out infinite;
    }
    
    @keyframes confetti-fall {
        to {
            transform: translateY(100vh) rotate(360deg);
            opacity: 0;
        }
    }
    
    .confetti {
        position: absolute;
        width: 10px;
        height: 10px;
        animation: confetti-fall 3s linear forwards;
    }
</style>
@endpush

@push('scripts')
<script>
// Animated Score Counter
function animateScore() {
    const scoreElement = document.getElementById('score-display');
    const target = parseInt(scoreElement.dataset.target);
    const duration = 2000;
    const step = target / (duration / 16);
    let current = 0;
    
    const timer = setInterval(() => {
        current += step;
        if (current >= target) {
            current = target;
            clearInterval(timer);
        }
        scoreElement.textContent = Math.floor(current);
    }, 16);
}

// Confetti Animation
function createConfetti() {
    const container = document.getElementById('confetti-container');
    if (!container) return;
    
    const colors = ['#FF6B6B', '#4ECDC4', '#45B7D1', '#FFA07A', '#98D8C8', '#F7DC6F', '#BB8FCE', '#85C1E2'];
    const confettiCount = 100;
    
    for (let i = 0; i < confettiCount; i++) {
        setTimeout(() => {
            const confetti = document.createElement('div');
            confetti.className = 'confetti';
            confetti.style.left = Math.random() * 100 + '%';
            confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
            confetti.style.animationDelay = Math.random() * 0.5 + 's';
            confetti.style.animationDuration = (Math.random() * 2 + 2) + 's';
            container.appendChild(confetti);
            
            setTimeout(() => confetti.remove(), 3500);
        }, i * 30);
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    animateScore();
    
    @if($attempt->score >= $attempt->quiz->passing_score)
    setTimeout(() => createConfetti(), 500);
    @endif
    
    // Smooth scroll for question cards
    const cards = document.querySelectorAll('.question-review-card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        setTimeout(() => {
            card.style.transition = 'all 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
});
</script>
@endpush
@endsection