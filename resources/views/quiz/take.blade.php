@extends('layouts.app')

@section('title', 'Quiz: ' . $quiz->title)

@section('content')
<!-- Floating Background Elements -->
<div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
    <div class="absolute top-20 left-10 text-yellow-400 text-3xl animate-pulse">⭐</div>
    <div class="absolute top-40 right-20 text-yellow-300 text-2xl animate-bounce" style="animation-delay: 0.5s;">⭐</div>
    <div class="absolute bottom-32 left-1/4 text-yellow-400 text-xl animate-pulse" style="animation-delay: 1s;">⭐</div>
</div>

<!-- Main Container - UKURAN DIPERKECIL -->
<div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header Quiz Card - COMPACT -->
    <div class="bg-white rounded-xl shadow-lg mb-4 overflow-hidden">
        <div class="bg-gradient-to-r from-purple-600 to-blue-500 p-4">
            <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4">
                <!-- Quiz Info -->
                <div class="flex-1">
                    <div class="flex items-center gap-2">
                        <span class="text-3xl">{{ $subject->icon ?? '📚' }}</span>
                        <div>
                            <h1 class="text-xl lg:text-2xl font-bold text-white">{{ $quiz->title }}</h1>
                            <p class="text-purple-100 text-sm font-semibold">{{ $subject->name }}</p>
                        </div>
                    </div>
                </div>
                
                <!-- Timer Card - COMPACT -->
                <div class="bg-white rounded-xl shadow-lg p-4 text-center min-w-[150px]">
                    <div class="text-xs font-bold text-gray-600 mb-1 flex items-center justify-center gap-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                        </svg>
                        Waktu Tersisa
                    </div>
                    <div id="timer" class="text-3xl font-bold text-purple-600 timer-display">
                        {{ $quiz->duration }}:00
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Progress Bar - COMPACT -->
        <div class="p-4 bg-gradient-to-br from-purple-50 to-blue-50">
            <div class="flex justify-between text-xs font-semibold text-gray-700 mb-2">
                <span class="flex items-center gap-1">
                    <svg class="w-4 h-4 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                        <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                    </svg>
                    Progress
                </span>
                <span class="px-2 py-0.5 bg-white rounded-full shadow-sm">
                    <span id="answered-count" class="text-purple-600 font-bold">0</span>
                    <span class="text-gray-500"> / {{ $quiz->questions->count() }}</span>
                </span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-3 shadow-inner overflow-hidden">
                <div id="progress-bar" class="progress-bar-animated h-3 rounded-full transition-all duration-500 ease-out relative overflow-hidden" style="width: 0%">
                    <div class="absolute inset-0 bg-gradient-to-r from-purple-600 via-blue-500 to-purple-600 animate-gradient"></div>
                </div>
            </div>
            <div id="progress-percentage" class="text-center mt-1 text-xs font-bold text-purple-600">0%</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-4">
        <!-- Navigasi Nomor Soal - COMPACT -->
        <div class="lg:col-span-1 order-2 lg:order-1">
            <div class="bg-white rounded-xl shadow-lg p-4 sticky top-4">
                <div class="flex items-center gap-2 mb-3">
                    <svg class="w-5 h-5 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
                    </svg>
                    <h3 class="font-bold text-gray-800">Navigasi Soal</h3>
                </div>
                
                <div class="grid grid-cols-5 gap-2 mb-4">
                    @foreach($quiz->questions as $index => $question)
                    <button 
                        type="button"
                        onclick="showQuestion({{ $index }})"
                        class="question-nav group relative w-10 h-10 rounded-lg border-2 border-gray-300 hover:border-purple-500 transition-all duration-300 flex items-center justify-center font-bold text-sm transform hover:scale-110 hover:shadow-md"
                        data-question="{{ $index }}"
                        data-question-id="{{ $question->id }}">
                        <span class="relative z-10">{{ $index + 1 }}</span>
                    </button>
                    @endforeach
                </div>
                
                <!-- Legend - COMPACT -->
                <div class="space-y-2 text-xs pt-3 border-t border-gray-200">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 rounded-lg border-2 border-purple-500 bg-purple-500 flex items-center justify-center text-white font-bold shadow">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                            </svg>
                        </div>
                        <span class="text-gray-700 font-semibold">Aktif</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 rounded-lg border-2 border-green-500 bg-green-500 flex items-center justify-center text-white font-bold shadow">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <span class="text-gray-700 font-semibold">Dijawab</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 rounded-lg border-2 border-gray-300 bg-white flex items-center justify-center text-gray-400 font-bold">?</div>
                        <span class="text-gray-700 font-semibold">Belum</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Area Soal - COMPACT -->
        <div class="lg:col-span-3 order-1 lg:order-2">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                @foreach($quiz->questions as $index => $question)
                <div class="question-container {{ $index === 0 ? '' : 'hidden' }} transition-all duration-300" data-question="{{ $index }}" data-question-id="{{ $question->id }}">
                    <div class="p-6">
                        <!-- Badge Nomor Soal - COMPACT -->
                        <div class="mb-4">
                            <span class="inline-flex items-center gap-2 px-3 py-1 bg-gradient-to-r from-purple-500 to-blue-500 text-white rounded-full text-xs font-bold shadow">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                                </svg>
                                Soal {{ $index + 1 }} dari {{ $quiz->questions->count() }}
                            </span>
                        </div>

                        <!-- Pertanyaan - COMPACT -->
                        <div class="mb-6 p-4 bg-gradient-to-br from-purple-50 to-blue-50 rounded-xl border-l-4 border-purple-500">
                            <h2 class="text-lg font-bold text-gray-800 leading-relaxed">
                                {{ $question->question }}
                            </h2>
                        </div>

                        <!-- Pilihan Jawaban - VISUAL FEEDBACK SUPER JELAS -->
                        <div class="space-y-3">
                            @foreach($question->options as $key => $option)
                            <label class="answer-option block cursor-pointer group">
                                <input 
                                    type="radio" 
                                    name="question_{{ $question->id }}" 
                                    value="{{ $key }}"
                                    class="hidden answer-radio"
                                    data-question-id="{{ $question->id }}"
                                    {{ isset($savedAnswers[$question->id]) && $savedAnswers[$question->id] === $key ? 'checked' : '' }}>
                                <!-- SUPER JELAS: Border TEBAL, Color kontras tinggi -->
                                <div class="answer-card relative p-4 border-4 border-gray-300 rounded-xl hover:border-blue-400 hover:bg-blue-50 transition-all duration-200 bg-white shadow-sm">
                                    <div class="flex items-center gap-4">
                                        <!-- ABCD Circle - BESAR dan TEGAS -->
                                        <div class="flex-shrink-0 relative">
                                            <div class="option-indicator w-12 h-12 rounded-full border-4 border-gray-400 flex items-center justify-center font-black text-xl transition-all duration-200 bg-white shadow-md">
                                                <span class="option-letter text-gray-700">{{ $key }}</span>
                                                <!-- Checkmark BESAR -->
                                                <svg class="checkmark-icon w-7 h-7 text-white absolute hidden" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="flex-1 text-gray-800 font-semibold text-base">
                                            {{ $option }}
                                        </div>
                                        <!-- Badge "DIPILIH" (Hidden by default) -->
                                        <div class="selected-badge hidden">
                                            <span class="inline-flex items-center gap-1 px-3 py-1 bg-green-500 text-white rounded-full text-xs font-bold shadow-lg">
                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                </svg>
                                                DIPILIH
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Navigasi Footer - COMPACT -->
                    <div class="flex justify-between p-4 bg-gray-50 border-t border-gray-200">
                        <button 
                            type="button"
                            onclick="prevQuestion()"
                            class="group flex items-center gap-2 px-4 py-2 border-2 border-gray-300 text-gray-700 rounded-lg hover:bg-gray-200 transition-all font-semibold text-sm {{ $index === 0 ? 'invisible' : '' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                            Sebelumnya
                        </button>

                        @if($index < $quiz->questions->count() - 1)
                        <button 
                            type="button"
                            onclick="nextQuestion()"
                            class="group flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-purple-600 to-blue-500 text-white rounded-lg hover:shadow-lg transition-all font-semibold text-sm">
                            Selanjutnya
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>
                        @else
                        <button 
                            type="button"
                            onclick="confirmSubmit()"
                            class="group flex items-center gap-2 px-6 py-2 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg hover:shadow-lg transition-all font-bold text-sm">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            Selesai & Submit
                        </button>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Form Submit -->
<form id="submit-form" action="{{ route('quiz.submit', $attempt) }}" method="POST" class="hidden">
    @csrf
</form>

@push('styles')
<style>
    @keyframes gradient {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }
    
    .animate-gradient {
        background-size: 200% 200%;
        animation: gradient 3s ease infinite;
    }
    
    .timer-display {
        font-variant-numeric: tabular-nums;
        transition: all 0.3s ease;
    }
    
    .timer-warning {
        animation: pulse-red 1s ease-in-out infinite;
    }
    
    @keyframes pulse-red {
        0%, 100% { 
            color: #DC2626;
            transform: scale(1);
        }
        50% { 
            color: #EF4444;
            transform: scale(1.05);
        }
    }
    
    /* SUPER JELAS: Visual feedback SANGAT KONTRAS saat jawaban dipilih */
    .answer-option .answer-card.selected,
    .answer-card.selected {
        border-color: #10B981 !important; /* GREEN - Universal "selected" color */
        border-width: 4px !important;
        background: linear-gradient(135deg, #D1FAE5 0%, #A7F3D0 100%) !important; /* Green gradient bg */
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.3), 0 8px 24px rgba(16, 185, 129, 0.4) !important;
        transform: scale(1.03) !important;
    }
    
    /* ABCD Circle - SUPER JELAS dengan GREEN saat dipilih */
    .answer-option .answer-card.selected .option-indicator,
    .answer-card.selected .option-indicator {
        border-color: #10B981 !important;
        border-width: 4px !important;
        background: linear-gradient(135deg, #10B981 0%, #059669 100%) !important; /* Solid green */
        box-shadow: 0 4px 16px rgba(16, 185, 129, 0.6) !important;
        animation: selected-pulse 0.6s ease-out;
    }
    
    /* Hide ABCD letter, show BIG checkmark saat dipilih */
    .answer-option .answer-card.selected .option-letter,
    .answer-card.selected .option-letter {
        display: none !important;
    }
    
    .answer-option .answer-card.selected .checkmark-icon,
    .answer-card.selected .checkmark-icon {
        display: block !important;
        animation: checkmark-pop 0.4s ease-out;
    }
    
    /* Show "DIPILIH" badge */
    .answer-option .answer-card.selected .selected-badge,
    .answer-card.selected .selected-badge {
        display: block !important;
        animation: badge-slide 0.4s ease-out;
    }
    
    /* Hover state - Clear indication */
    .answer-option:hover .answer-card:not(.selected) {
        border-color: #3B82F6 !important;
        background: #EFF6FF !important;
        transform: translateX(4px);
    }
    
    /* Animation for selection */
    @keyframes selected-pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.15); }
        100% { transform: scale(1); }
    }
    
    @keyframes checkmark-pop {
        0% { 
            transform: scale(0) rotate(-45deg);
            opacity: 0;
        }
        60% { 
            transform: scale(1.2) rotate(5deg);
        }
        100% { 
            transform: scale(1) rotate(0deg);
            opacity: 1;
        }
    }
    
    @keyframes badge-slide {
        0% { 
            transform: translateX(20px);
            opacity: 0;
        }
        100% { 
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    .question-nav.answered {
        border-color: #10B981 !important;
        background: linear-gradient(135deg, #10B981 0%, #059669 100%) !important;
        color: white !important;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
    }
    
    .question-nav.active {
        border-color: #8B5CF6 !important;
        background: linear-gradient(135deg, #8B5CF6 0%, #7C3AED 100%) !important;
        color: white !important;
        box-shadow: 0 6px 16px rgba(139, 92, 246, 0.5);
        transform: scale(1.1);
    }
    
    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    .question-container {
        animation: slideInRight 0.3s ease-out;
    }
</style>
@endpush

@push('scripts')
<script>
let currentQuestion = 0;
const totalQuestions = {{ $quiz->questions->count() }};
const quizDuration = {{ $quiz->duration }} * 60;
let timeRemaining = quizDuration;
let timerInterval;
const savedAnswers = @json($savedAnswers);

document.addEventListener('DOMContentLoaded', function() {
    startTimer();
    updateProgress();
    
    Object.keys(savedAnswers).forEach(questionId => {
        const navButton = document.querySelector(`[data-question-id="${questionId}"]`);
        if (navButton && navButton.classList.contains('question-nav')) {
            markAsAnswered(navButton);
        }
    });
    
    document.querySelectorAll('.answer-radio').forEach(radio => {
        // Method 1: Change event
        radio.addEventListener('change', function() {
            console.log('Radio changed:', this.value); // Debug
            updateAnswerUI(this);
            saveAnswer(this);
        });
    });
    
    // Method 2: Click event on label untuk response lebih cepat
    document.querySelectorAll('.answer-option').forEach(option => {
        option.addEventListener('click', function(e) {
            const radio = this.querySelector('.answer-radio');
            if (radio && !radio.checked) {
                radio.checked = true;
                console.log('Option clicked, radio checked'); // Debug
                updateAnswerUI(radio);
                saveAnswer(radio);
            }
        });
    });
    
    document.querySelectorAll('.answer-radio:checked').forEach(radio => {
        updateAnswerUI(radio);
    });
    
    updateNavigationButtons();
});

function startTimer() {
    updateTimerDisplay();
    
    timerInterval = setInterval(() => {
        timeRemaining--;
        updateTimerDisplay();
        
        if (timeRemaining <= 0) {
            clearInterval(timerInterval);
            alert('⏰ Waktu habis! Quiz akan otomatis disubmit.');
            document.getElementById('submit-form').submit();
        }
    }, 1000);
}

function updateTimerDisplay() {
    const minutes = Math.floor(timeRemaining / 60);
    const seconds = timeRemaining % 60;
    const display = `${minutes}:${seconds.toString().padStart(2, '0')}`;
    const timerEl = document.getElementById('timer');
    timerEl.textContent = display;
    
    if (timeRemaining <= 300) {
        timerEl.classList.add('timer-warning');
        timerEl.classList.remove('text-purple-600');
    } else {
        timerEl.classList.remove('timer-warning');
        timerEl.classList.add('text-purple-600');
    }
}

function showQuestion(index) {
    document.querySelectorAll('.question-container').forEach(container => {
        container.classList.add('hidden');
    });
    
    const targetQuestion = document.querySelector(`.question-container[data-question="${index}"]`);
    if (targetQuestion) {
        targetQuestion.classList.remove('hidden');
        currentQuestion = index;
        updateNavigationButtons();
        
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
}

function nextQuestion() {
    if (currentQuestion < totalQuestions - 1) {
        showQuestion(currentQuestion + 1);
    }
}

function prevQuestion() {
    if (currentQuestion > 0) {
        showQuestion(currentQuestion - 1);
    }
}

function updateNavigationButtons() {
    document.querySelectorAll('.question-nav').forEach(btn => {
        btn.classList.remove('active');
    });
    
    const activeBtn = document.querySelector(`.question-nav[data-question="${currentQuestion}"]`);
    if (activeBtn && !activeBtn.classList.contains('answered')) {
        activeBtn.classList.add('active');
    }
}

function saveAnswer(radio) {
    const questionId = radio.dataset.questionId;
    const answer = radio.value;
    
    fetch('{{ route("quiz.saveAnswer", $attempt) }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            question_id: questionId,
            user_answer: answer
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const navButton = document.querySelector(`.question-nav[data-question-id="${questionId}"]`);
            markAsAnswered(navButton);
            updateProgress();
        }
    })
    .catch(error => console.error('Error:', error));
}

function updateAnswerUI(radio) {
    const container = radio.closest('.question-container');
    
    // Reset all options in this question
    container.querySelectorAll('.answer-card').forEach(card => {
        card.classList.remove('selected');
        // Force remove inline styles
        card.style.borderColor = '';
        card.style.background = '';
        card.style.boxShadow = '';
        card.style.transform = '';
    });
    
    container.querySelectorAll('.selected-badge').forEach(badge => {
        badge.style.display = 'none';
    });
    
    container.querySelectorAll('.checkmark-icon').forEach(icon => {
        icon.style.display = 'none';
    });
    
    container.querySelectorAll('.option-letter').forEach(letter => {
        letter.style.display = 'flex';
    });
    
    // Mark selected with INSTANT CLEAR visual feedback
    const selectedCard = radio.closest('.answer-option').querySelector('.answer-card');
    const selectedBadge = radio.closest('.answer-option').querySelector('.selected-badge');
    const checkmark = radio.closest('.answer-option').querySelector('.checkmark-icon');
    const letter = radio.closest('.answer-option').querySelector('.option-letter');
    
    // Apply class
    selectedCard.classList.add('selected');
    
    // FORCE inline styles untuk memastikan terlihat INSTANT
    selectedCard.style.borderColor = '#10B981';
    selectedCard.style.borderWidth = '4px';
    selectedCard.style.background = 'linear-gradient(135deg, #D1FAE5 0%, #A7F3D0 100%)';
    selectedCard.style.boxShadow = '0 0 0 4px rgba(16, 185, 129, 0.3), 0 8px 24px rgba(16, 185, 129, 0.4)';
    selectedCard.style.transform = 'scale(1.03)';
    
    // Show badge and checkmark
    if (selectedBadge) selectedBadge.style.display = 'block';
    if (checkmark) checkmark.style.display = 'block';
    if (letter) letter.style.display = 'none';
    
    console.log('Answer selected:', radio.value); // Debug
}

function markAsAnswered(button) {
    if (button) {
        button.classList.remove('active');
        button.classList.add('answered');
    }
}

function updateProgress() {
    const answeredCount = document.querySelectorAll('.question-nav.answered').length;
    const percentage = (answeredCount / totalQuestions) * 100;
    
    document.getElementById('answered-count').textContent = answeredCount;
    document.getElementById('progress-bar').style.width = percentage + '%';
    document.getElementById('progress-percentage').textContent = Math.round(percentage) + '%';
}

function confirmSubmit() {
    const answeredCount = document.querySelectorAll('.question-nav.answered').length;
    const unanswered = totalQuestions - answeredCount;
    
    let message = '✅ Apakah Anda yakin ingin menyelesaikan quiz?';
    if (unanswered > 0) {
        message += `\n\n⚠️ Anda masih memiliki ${unanswered} soal yang belum dijawab.`;
    }
    
    if (confirm(message)) {
        clearInterval(timerInterval);
        document.getElementById('submit-form').submit();
    }
}
</script>
@endpush
@endsection