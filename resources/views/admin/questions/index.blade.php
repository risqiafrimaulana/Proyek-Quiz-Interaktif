@extends('layouts.app')

@section('title', 'Kelola Soal: ' . $quiz->title)

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.quizzes.index') }}" class="text-purple-600 hover:underline">← Kembali ke Quiz</a>
</div>

<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Kelola Soal</h1>
        <p class="text-gray-600 mt-1">{{ $quiz->title }} - {{ $quiz->subject->name }}</p>
    </div>
    <a href="{{ route('admin.questions.create', $quiz) }}" class="px-6 py-3 bg-gradient-to-r from-purple-600 to-blue-500 text-white font-semibold rounded-lg hover:opacity-90 transition">
        + Tambah Soal
    </a>
</div>

@if($questions->count() > 0)
<div class="space-y-4">
    @foreach($questions as $index => $question)
    <div class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md transition">
        <div class="flex items-start justify-between mb-4">
            <div class="flex-1">
                <div class="flex items-center gap-3 mb-3">
                    <span class="px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-sm font-semibold">
                        Soal {{ $index + 1 }}
                    </span>
                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-semibold">
                        {{ $question->points }} poin
                    </span>
                    <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-semibold">
                        Jawaban: {{ $question->correct_answer }}
                    </span>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ $question->question }}</h3>
                
                <div class="grid md:grid-cols-2 gap-3">
                    @foreach($question->options as $key => $option)
                    <div class="p-3 rounded-lg border-2 {{ $question->correct_answer === $key ? 'border-green-500 bg-green-50' : 'border-gray-200' }}">
                        <span class="font-semibold {{ $question->correct_answer === $key ? 'text-green-700' : 'text-gray-600' }}">{{ $key }}.</span>
                        <span class="{{ $question->correct_answer === $key ? 'text-green-900' : 'text-gray-700' }}">{{ $option }}</span>
                    </div>
                    @endforeach
                </div>

                @if($question->explanation)
                <div class="mt-4 p-3 bg-blue-50 rounded-lg">
                    <p class="text-sm text-blue-900"><strong>Pembahasan:</strong> {{ $question->explanation }}</p>
                </div>
                @endif
            </div>

            <div class="ml-6 flex gap-2">
                <a href="{{ route('admin.questions.edit', $question) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </a>
                <form action="{{ route('admin.questions.destroy', $question) }}" method="POST" onsubmit="return confirm('Yakin hapus soal ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>
@else
<div class="bg-white rounded-xl p-12 text-center">
    <svg class="w-20 h-20 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
    </svg>
    <p class="text-gray-500 mb-4">Belum ada soal untuk quiz ini</p>
    <a href="{{ route('admin.questions.create', $quiz) }}" class="inline-block px-6 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
        Tambah Soal Pertama
    </a>
</div>
@endif
@endsection

