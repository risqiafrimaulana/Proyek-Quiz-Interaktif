@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<!-- Floating Background Elements -->
<div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
    <div class="absolute top-20 left-10 text-yellow-400 text-4xl animate-pulse">⭐</div>
    <div class="absolute top-40 right-20 text-yellow-300 text-3xl animate-bounce" style="animation-delay: 0.5s;">⭐</div>
    <div class="absolute bottom-32 left-1/4 text-yellow-400 text-2xl animate-pulse" style="animation-delay: 1s;">🦋</div>
    <div class="absolute top-1/3 right-1/3 text-blue-300 text-5xl opacity-20">📚</div>
    <div class="absolute bottom-20 right-10 text-green-300 text-4xl opacity-20">🎓</div>
</div>

<!-- Main Container with Max Width -->
<div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- DYNAMIC GREETING HEADER -->
    @php
    $motivationalMessages = [
        [
            'text' => 'Asah Otakmu! Taklukkan Kuis Seru!',
            'emoji' => '🧠',
            'gradient' => 'from-purple-600 to-blue-500'
        ],
        [
            'text' => 'Happy Studying Guys!',
            'emoji' => '📚',
            'gradient' => 'from-green-500 to-teal-500'
        ],
        [
            'text' => 'Jangan Ragu, Jangan Bimbang, Belajar untuk Maju!',
            'emoji' => '🚀',
            'gradient' => 'from-orange-500 to-red-500'
        ],
        [
            'text' => 'Semangat Belajar Hari Ini!',
            'emoji' => '💪',
            'gradient' => 'from-blue-600 to-indigo-600'
        ],
        [
            'text' => 'Ayo Raih Prestasi Terbaikmu!',
            'emoji' => '🏆',
            'gradient' => 'from-yellow-500 to-orange-500'
        ],
        [
            'text' => 'Setiap Quiz adalah Kesempatan untuk Berkembang!',
            'emoji' => '🌟',
            'gradient' => 'from-pink-500 to-purple-600'
        ]
    ];
    
    // Random message setiap page load
    $randomMessage = $motivationalMessages[array_rand($motivationalMessages)];
    @endphp

    <!-- Dynamic Greeting Card with Animation -->
    <div class="mb-8 overflow-hidden rounded-2xl shadow-2xl">
        <div class="bg-gradient-to-r {{ $randomMessage['gradient'] }} p-8 relative">
            <!-- Animated Background Pattern -->
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-0 left-0 w-32 h-32 bg-white rounded-full -translate-x-1/2 -translate-y-1/2"></div>
                <div class="absolute bottom-0 right-0 w-40 h-40 bg-white rounded-full translate-x-1/3 translate-y-1/3"></div>
            </div>
            
            <div class="relative z-10 text-center">
                <!-- Emoji with Animation -->
                <div class="inline-block mb-4 animate-bounce-slow">
                    <span class="text-7xl">{{ $randomMessage['emoji'] }}</span>
                </div>
                
                <!-- Dynamic Message -->
                <h1 class="text-3xl lg:text-4xl font-black text-white mb-3 drop-shadow-lg animate-fade-in">
                    {{ $randomMessage['text'] }}
                </h1>
                
                <!-- Welcome Message -->
                <p class="text-xl text-white/90 font-semibold animate-slide-up">
                    Selamat datang kembali, <span class="font-bold">{{ auth()->user()->name }}</span>! 👋
                </p>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 gap-6 mb-8 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Card 1: Total Attempts -->
        <div class="group relative overflow-hidden bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
            <div class="absolute inset-0 bg-gradient-to-br from-purple-50 to-purple-100 opacity-50"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg transform group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"/>
                        </svg>
                    </div>
                </div>
                <dt class="text-sm font-medium text-gray-600 mb-1">Total Attempts</dt>
                <dd class="text-4xl font-bold text-gray-800">{{ $stats['total_attempts'] ?? 0 }}</dd>
            </div>
            <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-purple-500 to-purple-600"></div>
        </div>

        <!-- Card 2: Completed -->
        <div class="group relative overflow-hidden bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
            <div class="absolute inset-0 bg-gradient-to-br from-blue-50 to-blue-100 opacity-50"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg transform group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
                <dt class="text-sm font-medium text-gray-600 mb-1">Completed</dt>
                <dd class="text-4xl font-bold text-gray-800">{{ $stats['completed_quizzes'] ?? 0 }}</dd>
            </div>
            <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-blue-500 to-blue-600"></div>
        </div>

        <!-- Card 3: Average Score -->
        <div class="group relative overflow-hidden bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
            <div class="absolute inset-0 bg-gradient-to-br from-green-50 to-green-100 opacity-50"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg transform group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    </div>
                </div>
                <dt class="text-sm font-medium text-gray-600 mb-1">Average Score</dt>
                <dd class="text-4xl font-bold text-gray-800">{{ round($stats['average_score'] ?? 0, 1) }}</dd>
            </div>
            <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-green-500 to-green-600"></div>
        </div>

        <!-- Card 4: Subjects -->
        <div class="group relative overflow-hidden bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
            <div class="absolute inset-0 bg-gradient-to-br from-pink-50 to-pink-100 opacity-50"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-gradient-to-br from-pink-500 to-pink-600 rounded-xl shadow-lg transform group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3z"/>
                        </svg>
                    </div>
                </div>
                <dt class="text-sm font-medium text-gray-600 mb-1">Subjects</dt>
                <dd class="text-4xl font-bold text-gray-800">{{ $stats['subjects_studied'] ?? 0 }}</dd>
            </div>
            <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-pink-500 to-pink-600"></div>
        </div>
    </div>

    <!-- Content Grid -->
    <div class="grid gap-6 lg:grid-cols-3">
        <!-- Recent Activity -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="flex items-center justify-between p-6 bg-gradient-to-r from-purple-50 to-blue-50 border-b border-gray-200">
                    <h2 class="text-xl font-bold text-gray-800">📋 Recent Activity</h2>
                    @if(Route::has('activity.index'))
                    <a href="{{ route('activity.index') }}" class="text-sm font-semibold text-purple-600 hover:text-purple-700 transition">View All →</a>
                    @endif
                </div>
                <div class="p-6">
                    @if(isset($recentAttempts) && count($recentAttempts) > 0)
                        @foreach($recentAttempts as $attempt)
                        <div class="group flex items-center justify-between p-4 mb-3 bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl hover:from-purple-50 hover:to-blue-50 transition-all duration-300 transform hover:scale-[1.02]">
                            <div class="flex items-center space-x-4">
                                <div class="flex-shrink-0">
                                    <div class="flex items-center justify-center w-14 h-14 text-3xl rounded-xl bg-white shadow-md group-hover:shadow-lg transition-shadow">
                                        {{ $attempt->quiz->subject->icon ?? '📝' }}
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-bold text-gray-800 truncate">{{ $attempt->quiz->title }}</p>
                                    <p class="text-xs text-gray-600">
                                        {{ $attempt->quiz->subject->name }} • {{ $attempt->completed_at->diffForHumans() }}
                                    </p>
                                </div>
                            </div>
                            <div class="flex flex-col items-end">
                                <span class="text-2xl font-bold {{ $attempt->score >= $attempt->quiz->passing_score ? 'text-green-600' : 'text-red-600' }}">
                                    {{ number_format($attempt->score, 0) }}
                                </span>
                                <a href="{{ route('quiz.review', $attempt) }}" class="text-xs font-semibold text-purple-600 hover:text-purple-700 transition">Review →</a>
                            </div>
                        </div>
                        @endforeach
                    @else
                    <div class="py-16 text-center">
                        <div class="inline-block p-6 bg-gray-100 rounded-full mb-4">
                            <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800 mb-2">Belum Ada Aktivitas</h3>
                        <p class="text-sm text-gray-600 mb-6">Mulai kerjakan quiz untuk melihat aktivitas Anda</p>
                        @if(Route::has('subjects.index'))
                        <a href="{{ route('subjects.index') }}" class="inline-block px-6 py-3 text-sm font-bold text-white bg-gradient-to-r from-purple-600 to-blue-500 rounded-xl hover:shadow-lg transition-all transform hover:-translate-y-1">
                            Mulai Quiz Sekarang 🚀
                        </a>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Mata Pelajaran Sidebar -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="p-6 bg-gradient-to-r from-green-50 to-teal-50 border-b border-gray-200">
                    <h2 class="text-xl font-bold text-gray-800">📚 Mata Pelajaran</h2>
                </div>
                <div class="p-6 space-y-3">
                    @if(isset($subjects) && count($subjects) > 0)
                        @foreach($subjects as $subject)
                        <a href="{{ route('subjects.show', $subject) }}" class="group flex items-center p-4 rounded-xl transition-all duration-300 hover:shadow-lg bg-gradient-to-r from-gray-50 to-gray-100 hover:from-purple-50 hover:to-blue-50 transform hover:scale-[1.02]">
                            <div class="flex items-center flex-1 space-x-3">
                                <span class="text-3xl transform group-hover:scale-110 transition-transform">{{ $subject->icon ?? '📚' }}</span>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-bold text-gray-800 truncate">{{ $subject->name }}</p>
                                    <p class="text-xs text-gray-600">
                                        {{ $subject->quizzes_count ?? 0 }} quiz tersedia
                                    </p>
                                </div>
                            </div>
                            <svg class="w-5 h-5 text-purple-600 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                        @endforeach
                    @else
                    <div class="py-12 text-center">
                        <div class="inline-block p-4 bg-gray-100 rounded-full mb-3">
                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                        <p class="text-sm text-gray-600">Belum ada mata pelajaran</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }
    
    @keyframes bounce-slow {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes slide-up {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .animate-bounce-slow {
        animation: bounce-slow 2s ease-in-out infinite;
    }
    
    .animate-fade-in {
        animation: fade-in 0.8s ease-out;
    }
    
    .animate-slide-up {
        animation: slide-up 1s ease-out 0.3s both;
    }
</style>
@endsection