@extends('layouts.app')

@section('title', 'Kelola Quiz')

@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Kelola Quiz</h1>
        <p class="text-gray-600 mt-1">Manajemen data quiz</p>
    </div>
    <a href="{{ route('admin.quizzes.create') }}" class="px-6 py-3 bg-gradient-to-r from-purple-600 to-blue-500 text-white font-semibold rounded-lg hover:opacity-90 transition">
        + Tambah Quiz
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Judul Quiz</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Mata Pelajaran</th>
                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase">Soal</th>
                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase">Durasi</th>
                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase">Status</th>
                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @foreach($quizzes as $quiz)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4">
                    <div class="font-semibold text-gray-900">{{ $quiz->title }}</div>
                    <div class="text-sm text-gray-500">{{ $quiz->slug }}</div>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2">
                        <span class="text-xl">{{ $quiz->subject->icon }}</span>
                        <span class="text-gray-700">{{ $quiz->subject->name }}</span>
                    </div>
                </td>
                <td class="px-6 py-4 text-center">
                    <a href="{{ route('admin.questions.index', $quiz) }}" class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-semibold hover:bg-blue-200 transition">
                        {{ $quiz->questions_count }} soal
                    </a>
                </td>
                <td class="px-6 py-4 text-center">
                    <span class="text-gray-900 font-semibold">{{ $quiz->duration }} min</span>
                </td>
                <td class="px-6 py-4 text-center">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $quiz->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                        {{ $quiz->is_active ? 'Aktif' : 'Tidak Aktif' }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center justify-center gap-2">
                        <a href="{{ route('admin.questions.index', $quiz) }}" class="p-2 text-green-600 hover:bg-green-50 rounded-lg" title="Kelola Soal">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </a>
                        <a href="{{ route('admin.quizzes.edit', $quiz) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </a>
                        <form action="{{ route('admin.quizzes.destroy', $quiz) }}" method="POST" onsubmit="return confirm('Yakin hapus quiz ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection