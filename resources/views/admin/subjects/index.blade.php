@extends('layouts.app')

@section('title', 'Kelola Mata Pelajaran')

@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Kelola Mata Pelajaran</h1>
        <p class="text-gray-600 mt-1">Manajemen data mata pelajaran</p>
    </div>
    <a href="{{ route('admin.subjects.create') }}" class="px-6 py-3 bg-gradient-to-r from-purple-600 to-blue-500 text-white font-semibold rounded-lg hover:opacity-90 transition">
        + Tambah Mata Pelajaran
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Icon</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Nama</th>
                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase">Jumlah Quiz</th>
                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase">Order</th>
                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase">Status</th>
                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @foreach($subjects as $subject)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4">
                    <div class="w-12 h-12 rounded-lg flex items-center justify-center text-2xl" style="background-color: {{ $subject->color }}20">
                        {{ $subject->icon }}
                    </div>
                </td>
                <td class="px-6 py-4">
                    <div class="font-semibold text-gray-900">{{ $subject->name }}</div>
                    <div class="text-sm text-gray-500">{{ $subject->slug }}</div>
                </td>
                <td class="px-6 py-4 text-center">
                    <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-semibold">
                        {{ $subject->quizzes_count }} quiz
                    </span>
                </td>
                <td class="px-6 py-4 text-center">
                    <span class="font-semibold text-gray-900">{{ $subject->order }}</span>
                </td>
                <td class="px-6 py-4 text-center">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $subject->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                        {{ $subject->is_active ? 'Aktif' : 'Tidak Aktif' }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center justify-center gap-2">
                        <a href="{{ route('admin.subjects.edit', $subject) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </a>
                        <form action="{{ route('admin.subjects.destroy', $subject) }}" method="POST" onsubmit="return confirm('Yakin hapus mata pelajaran ini?')">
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

