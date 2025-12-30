@extends('layouts.app')

@section('title', $quiz->title)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="p-8" style="background: linear-gradient(135deg, {{ $quiz->subject->color }}20 0%, {{ $quiz->subject->color }}40 100%)">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-16 h-16 rounded-2xl flex items-center justify-center text-4xl bg-white shadow-lg">
                    {{ $quiz->subject->icon }}
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ $quiz->title }}</h1>
                    <p class="text-gray-600">{{ $quiz->subject->name }}</p>
                </div>
            </div>
        </div>

        <div class="p-8">
            <div class="mb-8">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Informasi Quiz</h2>
                <div class="grid md:grid-cols-3 gap-4">
                    <div class="p-4 bg-gray-50 rounded-lg">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-purple-100 rounded-lg">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Durasi</p>
                                <p class="font-bold text-gray-900">{{ $quiz->duration }} menit</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 bg-gray-50 rounded-lg">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-blue-100 rounded-lg">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Jumlah Soal</p>
                                <p class="font-bold text-gray-900">{{ $quiz->questions->count() }} soal</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 bg-gray-50 rounded-lg">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-green-100 rounded-lg">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Passing Score</p>
                                <p class="font-bold text-gray-900">{{ $quiz->passing_score }}%</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if($previousAttempts->count() > 0)
            <div class="mb-8">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Riwayat Percobaan</h2>
                <div class="space-y-3">
                    @foreach($previousAttempts as $attempt)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div>
                            <p class="font-semibold text-gray-900">Percobaan #{{ $loop->iteration }}</p>
                            <p class="text-sm text-gray-500">{{ $attempt->finished_at->format('d M Y, H:i') }}</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="text-right">
                                <p class="text-2xl font-bold" style="color: {{ $attempt->isPassed() ? '#10B981' : '#EF4444' }}">
                                    {{ $attempt->score }}
                                </p>
                                <p class="text-xs text-gray-500">{{ $attempt->correct_answers }}/{{ $attempt->total_questions }} benar</p>
                            </div>
                            <a href="{{ route('quiz.review', [$quiz, $attempt]) }}" class="px-4 py-2 text-purple-600 hover:bg-purple-50 rounded-lg transition">
                                Review
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="p-6 bg-yellow-50 border-l-4 border-yellow-400 rounded-lg mb-6">
                <div class="flex items-start gap-3">
                    <svg class="w-6 h-6 text-yellow-600 mt-1" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <p class="font-semibold text-yellow-800 mb-1">Perhatian!</p>
                        <ul class="text-sm text-yellow-700 list-disc list-inside space-y-1">
                            <li>Pastikan koneksi internet Anda stabil</li>
                            <li>Jawaban akan tersimpan otomatis</li>
                            <li>Timer akan berjalan setelah Anda memulai quiz</li>
                            <li>Anda dapat mengubah jawaban sebelum submit</li>
                        </ul>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('quiz.start', $quiz) }}">
                @csrf
                <button type="submit" class="w-full py-4 bg-gradient-to-r from-purple-600 to-blue-500 text-white font-bold text-lg rounded-lg hover:opacity-90 transition transform hover:scale-105">
                    Mulai Quiz Sekarang
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
