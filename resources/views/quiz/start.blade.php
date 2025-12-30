@extends('layouts.app')

@section('title', 'Quiz: ' . $quiz->title)

@section('content')
<div class="max-w-7xl mx-auto px-4">
    
    <!-- Sticky Timer & Progress Header -->
    <div class="sticky top-16 z-30 mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border-2 border-gray-100 dark:border-gray-700 p-4 backdrop-blur-lg bg-opacity-95">
            <div class="flex items-center justify-between mb-3">
                <!-- Quiz Info -->
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-3 bg-gradient-to-r from-red-50 to-orange-50 dark:from-red-900/20 dark:to-orange-900/20 px-4 py-2 rounded-xl">
                        <svg class="w-6 h-6 text-red-500 animate-pulse" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                        </svg>
                        <span id="timer" class="text-2xl font-bold text-red-600 dark:text-red-400 tabular-nums">{{ $quiz->duration }}:00</span>
                    </div>
                    <div class="text-sm text-gray-600 dark:text-gray-400 bg-gray-50 dark:bg-gray-700 px-4 py-2 rounded-xl font-semibold">
                        Soal <span id="current-question" class="text-purple-600 dark:text-purple-400 text-lg">1</span> / {{ $quiz->questions->count() }}
                    </div>
                </div>
                
                <!-- Submit Button -->
                <button onclick="confirmSubmit()" class="px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-xl hover:from-green-700 hover:to-emerald-700 transition-all transform hover:scale-105 font-bold shadow-lg flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Submit Quiz
                </button>
            </div>
            
            <!-- Progress Bar -->
            <div class="relative">
                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3 overflow-hidden">
                    <div id="progress-bar" class="bg-gradient-to-r from-purple-600 via-blue-500 to-green-500 h-3 rounded-full transition-all duration-500 ease-out relative" style="width: 0%">
                        <div class="absolute inset-0 bg-white opacity-30 animate-pulse"></div>
                    </div>
                </div>
                <div class="absolute -top-1 transition-all duration-500" id="progress-marker" style="left: 0%">
                    <div class="w-5 h-5 bg-white border-4 border-purple-600 rounded-full shadow-lg"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid lg:grid-cols-4 gap-6">
        <!-- Questions Area -->
        <div class="lg:col-span-3">
            <div id="questions-container" class="relative">
                @foreach($quiz->questions as $index => $question)
                <div class="question-card {{ $index === 0 ? 'animate-slide-in' : 'hidden' }}" data-question="{{ $index + 1 }}">
                    <!-- Question Card -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border-2 border-gray-100 dark:border-gray-700 p-8 relative overflow-hidden">
                        
                        <!-- Decorative Elements -->
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-purple-400/10 to-blue-400/10 rounded-full blur-3xl"></div>
                        <div class="absolute bottom-0 left-0 w-32 h-32 bg-gradient-to-tr from-blue-400/10 to-purple-400/10 rounded-full blur-3xl"></div>
                        
                        <!-- Question Header -->
                        <div class="relative mb-6">
                            <div class="flex items-center gap-3 mb-4">
                                <span class="px-4 py-2 bg-gradient-to-r from-purple-600 to-blue-600 text-white rounded-xl text-sm font-bold shadow-lg">
                                    Soal {{ $index + 1 }}
                                </span>
                                <span class="px-3 py-2 bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400 rounded-lg text-sm font-bold flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                    {{ $question->points }} poin
                                </span>
                            </div>
                            <h2 class="text-xl lg:text-2xl font-bold text-gray-900 dark:text-white leading-relaxed">
                                {{ $question->question }}
                            </h2>
                        </div>

                        <!-- Answer Options -->
                        <div class="space-y-3 relative">
                            @foreach($question->options as $key => $option)
                            <label class="block group cursor-pointer">
                                <div class="relative p-5 border-2 border-gray-200 dark:border-gray-700 rounded-xl transition-all duration-300 hover:border-purple-500 hover:shadow-lg hover:-translate-y-1 bg-white dark:bg-gray-800 group-hover:bg-gradient-to-r group-hover:from-purple-50 group-hover:to-blue-50 dark:group-hover:from-purple-900/20 dark:group-hover:to-blue-900/20">
                                    <div class="flex items-center gap-4">
                                        <!-- Custom Radio -->
                                        <div class="relative flex-shrink-0">
                                            <input type="radio" 
                                                name="question_{{ $question->id }}" 
                                                value="{{ $key }}" 
                                                {{ isset($existingAnswers[$question->id]) && $existingAnswers[$question->id]->user_answer === $key ? 'checked' : '' }}
                                                class="peer sr-only" 
                                                onchange="saveAnswer({{ $question->id }}, this.value, {{ $index + 1 }})"
                                                id="q{{ $question->id }}_{{ $key }}">
                                            <div class="w-6 h-6 border-2 border-gray-300 dark:border-gray-600 rounded-full peer-checked:border-purple-600 peer-checked:bg-purple-600 transition-all flex items-center justify-center">
                                                <div class="w-2 h-2 bg-white rounded-full opacity-0 peer-checked:opacity-100 transition-opacity"></div>
                                            </div>
                                        </div>
                                        
                                        <!-- Option Text -->
                                        <div class="flex-1 flex items-center gap-3">
                                            <span class="w-8 h-8 flex items-center justify-center bg-gradient-to-br from-purple-500 to-blue-500 text-white font-bold rounded-lg text-sm shadow-md">
                                                {{ $key }}
                                            </span>
                                            <span class="text-base lg:text-lg text-gray-900 dark:text-white font-medium group-hover:text-purple-600 dark:group-hover:text-purple-400 transition-colors">
                                                {{ $option }}
                                            </span>
                                        </div>

                                        <!-- Check Icon (when selected) -->
                                        <svg class="w-6 h-6 text-green-500 opacity-0 peer-checked:opacity-100 transition-opacity hidden peer-checked:block absolute right-5 top-1/2 -translate-y-1/2" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>
                            </label>
                            @endforeach
                        </div>

                        <!-- Navigation Buttons -->
                        <div class="flex justify-between items-center mt-8 pt-6 border-t-2 border-gray-100 dark:border-gray-700">
                            <button onclick="prevQuestion()" class="px-6 py-3 border-2 border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition-all font-semibold flex items-center gap-2 {{ $index === 0 ? 'invisible' : '' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                </svg>
                                Sebelumnya
                            </button>
                            
                            <div class="text-sm text-gray-500 dark:text-gray-400 font-medium">
                                {{ $index + 1 }} dari {{ $quiz->questions->count() }}
                            </div>
                            
                            <button onclick="nextQuestion()" class="px-6 py-3 bg-gradient-to-r from-purple-600 to-blue-600 text-white rounded-xl hover:from-purple-700 hover:to-blue-700 transition-all font-semibold flex items-center gap-2 shadow-lg {{ $index === count($quiz->questions) - 1 ? 'invisible' : '' }}">
                                Selanjutnya
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Question Navigation Sidebar -->
        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border-2 border-gray-100 dark:border-gray-700 p-6 sticky top-36">
                <div class="flex items-center gap-2 mb-4">
                    <svg class="w-5 h-5 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM2 11a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4z"/>
                    </svg>
                    <h3 class="font-bold text-gray-900 dark:text-white">Navigasi Soal</h3>
                </div>
                
                <div class="grid grid-cols-5 gap-2 mb-6" id="question-nav">
                    @foreach($quiz->questions as $index => $question)
                    <button onclick="goToQuestion({{ $index + 1 }})" 
                        class="question-nav-btn {{ $index === 0 ? 'active' : '' }}" 
                        data-nav="{{ $index + 1 }}"
                        id="nav-{{ $question->id }}">
                        {{ $index + 1 }}
                    </button>
                    @endforeach
                </div>
                
                <!-- Legend -->
                <div class="pt-4 border-t border-gray-200 dark:border-gray-700 space-y-3 text-xs">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-gradient-to-br from-purple-600 to-blue-600 rounded-lg flex items-center justify-center text-white font-bold shadow-md">1</div>
                        <span class="text-gray-600 dark:text-gray-400 font-medium">Soal Aktif</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-green-100 dark:bg-green-900/30 border-2 border-green-500 rounded-lg flex items-center justify-center text-green-700 dark:text-green-400 font-bold">2</div>
                        <span class="text-gray-600 dark:text-gray-400 font-medium">Sudah Dijawab</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 border-2 border-gray-300 dark:border-gray-600 rounded-lg flex items-center justify-center text-gray-500 dark:text-gray-400 font-bold">3</div>
                        <span class="text-gray-600 dark:text-gray-400 font-medium">Belum Dijawab</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Submit Form -->
<form id="submit-form" method="POST" action="{{ route('quiz.submit', $quiz) }}" class="hidden">
    @csrf
</form>

<!-- Confirmation Modal -->
<div id="submit-modal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl max-w-md w-full p-8 transform scale-95 opacity-0 transition-all" id="modal-content">
        <div class="text-center mb-6">
            <div class="w-16 h-16 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Submit Quiz?</h3>
            <p class="text-gray-600 dark:text-gray-400">Pastikan semua jawaban sudah benar. Anda tidak bisa mengubah jawaban setelah submit.</p>
        </div>
        <div class="flex gap-3">
            <button onclick="closeModal()" class="flex-1 px-6 py-3 border-2 border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition font-semibold">
                Batal
            </button>
            <button onclick="submitQuiz()" class="flex-1 px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-xl hover:from-green-700 hover:to-emerald-700 transition font-semibold shadow-lg">
                Ya, Submit
            </button>
        </div>
    </div>
</div>

@push('styles')
<style>
    .question-nav-btn {
        @apply w-10 h-10 rounded-lg border-2 border-gray-300 dark:border-gray-600 flex items-center justify-center font-bold transition-all hover:scale-110 text-gray-600 dark:text-gray-400;
    }
    .question-nav-btn.active {
        @apply bg-gradient-to-br from-purple-600 to-blue-600 text-white border-purple-600 shadow-lg scale-110;
    }
    .question-nav-btn.answered {
        @apply bg-green-100 dark:bg-green-900/30 border-green-500 text-green-700 dark:text-green-400;
    }
    
    @keyframes slide-in {
        from {
            opacity: 0;
            transform: translateX(20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    .animate-slide-in {
        animation: slide-in 0.3s ease-out;
    }
</style>
@endpush

@push('scripts')
<script>
let currentQuestion = 1;
const totalQuestions = {{ $quiz->questions->count() }};
const attemptId = {{ $ongoingAttempt->id }};
const endTime = new Date(new Date('{{ $ongoingAttempt->started_at }}').getTime() + {{ $quiz->duration }} * 60000);

// Timer with warning
const timerInterval = setInterval(function() {
    const now = new Date().getTime();
    const distance = endTime - now;
    
    if (distance < 0) {
        clearInterval(timerInterval);
        alert('⏰ Waktu habis! Quiz akan di-submit otomatis.');
        document.getElementById('submit-form').submit();
        return;
    }
    
    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((distance % (1000 * 60)) / 1000);
    
    const timerEl = document.getElementById('timer');
    timerEl.textContent = (minutes < 10 ? '0' : '') + minutes + ':' + (seconds < 10 ? '0' : '') + seconds;
    
    if (distance < 60000) {
        timerEl.classList.add('animate-pulse', 'text-red-600');
    }
    if (distance < 300000) { // 5 minutes
        timerEl.parentElement.classList.add('animate-pulse');
    }
}, 1000);

function updateProgress() {
    const progress = (currentQuestion / totalQuestions) * 100;
    document.getElementById('progress-bar').style.width = progress + '%';
    document.getElementById('progress-marker').style.left = `calc(${progress}% - 10px)`;
    document.getElementById('current-question').textContent = currentQuestion;
}

function goToQuestion(num) {
    const allCards = document.querySelectorAll('.question-card');
    const targetCard = document.querySelector(`[data-question="${num}"]`);
    
    allCards.forEach(card => card.classList.add('hidden'));
    targetCard.classList.remove('hidden');
    targetCard.classList.add('animate-slide-in');
    
    document.querySelectorAll('.question-nav-btn').forEach(btn => btn.classList.remove('active'));
    document.querySelector(`[data-nav="${num}"]`).classList.add('active');
    
    currentQuestion = num;
    updateProgress();
    
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function nextQuestion() {
    if (currentQuestion < totalQuestions) {
        goToQuestion(currentQuestion + 1);
    }
}

function prevQuestion() {
    if (currentQuestion > 1) {
        goToQuestion(currentQuestion - 1);
    }
}

function saveAnswer(questionId, answer, questionNum) {
    fetch('{{ route("quiz.saveAnswer") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            attempt_id: attemptId,
            question_id: questionId,
            answer: answer
        })
    }).then(response => response.json())
      .then(data => {
        if(data.success) {
            const navBtn = document.getElementById('nav-' + questionId);
            navBtn.classList.add('answered');
            navBtn.classList.add('animate-pulse');
            setTimeout(() => navBtn.classList.remove('animate-pulse'), 500);
        }
    });
}

function confirmSubmit() {
    const modal = document.getElementById('submit-modal');
    const modalContent = document.getElementById('modal-content');
    modal.classList.remove('hidden');
    setTimeout(() => {
        modalContent.classList.remove('scale-95', 'opacity-0');
        modalContent.classList.add('scale-100', 'opacity-100');
    }, 10);
}

function closeModal() {
    const modal = document.getElementById('submit-modal');
    const modalContent = document.getElementById('modal-content');
    modalContent.classList.add('scale-95', 'opacity-0');
    modalContent.classList.remove('scale-100', 'opacity-100');
    setTimeout(() => modal.classList.add('hidden'), 200);
}

function submitQuiz() {
    document.getElementById('submit-form').submit();
}

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    if (e.key === 'ArrowRight') nextQuestion();
    if (e.key === 'ArrowLeft') prevQuestion();
});

// Check existing answers on load
document.querySelectorAll('input[type="radio"]:checked').forEach(radio => {
    const questionId = radio.name.replace('question_', '');
    document.getElementById('nav-' + questionId)?.classList.add('answered');
});

// Warn before leaving
window.addEventListener('beforeunload', function(e) {
    e.preventDefault();
    e.returnValue = '';
});

updateProgress();
</script>
@endpush
@endsection