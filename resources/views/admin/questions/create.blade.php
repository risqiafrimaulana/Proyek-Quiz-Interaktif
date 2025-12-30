@extends('layouts.app')

@section('title', 'Tambah Soal')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('admin.questions.index', $quiz) }}" class="text-purple-600 hover:underline">← Kembali ke Daftar Soal</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Tambah Soal Baru</h1>
        <p class="text-gray-600 mb-6">{{ $quiz->title }} - {{ $quiz->subject->name }}</p>

        <form method="POST" action="{{ route('admin.questions.store', $quiz) }}">
            @csrf

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Pertanyaan</label>
                <textarea name="question" rows="4" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">{{ old('question') }}</textarea>
                @error('question')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-3">Pilihan Jawaban</label>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Opsi A</label>
                        <input type="text" name="option_a" value="{{ old('option_a') }}" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Opsi B</label>
                        <input type="text" name="option_b" value="{{ old('option_b') }}" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Opsi C</label>
                        <input type="text" name="option_c" value="{{ old('option_c') }}" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Opsi D</label>
                        <input type="text" name="option_d" value="{{ old('option_d') }}" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>
                </div>
            </div>

            <div class="grid md:grid-cols-3 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Jawaban Benar</label>
                    <select name="correct_answer" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">Pilih</option>
                        <option value="A" {{ old('correct_answer') === 'A' ? 'selected' : '' }}>A</option>
                        <option value="B" {{ old('correct_answer') === 'B' ? 'selected' : '' }}>B</option>
                        <option value="C" {{ old('correct_answer') === 'C' ? 'selected' : '' }}>C</option>
                        <option value="D" {{ old('correct_answer') === 'D' ? 'selected' : '' }}>D</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Poin</label>
                    <input type="number" name="points" value="{{ old('points', 10) }}" required min="1"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Urutan</label>
                    <input type="number" name="order" value="{{ old('order', 0) }}" min="0"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Pembahasan (Opsional)</label>
                <textarea name="explanation" rows="3"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">{{ old('explanation') }}</textarea>
                <p class="mt-1 text-xs text-gray-500">Penjelasan tentang jawaban yang benar</p>
            </div>

            <div class="flex gap-4">
                <a href="{{ route('admin.questions.index', $quiz) }}" class="flex-1 py-3 text-center border-2 border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition font-semibold">
                    Batal
                </a>
                <button type="submit" class="flex-1 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition font-semibold">
                    Simpan Soal
                </button>
            </div>
        </form>
    </div>
</div>
@endsection