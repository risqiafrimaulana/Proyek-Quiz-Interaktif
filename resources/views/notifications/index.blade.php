@extends('layouts.app')

@section('title', 'Notifikasi')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Notifikasi</h1>
        
        @if($notifications->where('is_read', false)->count() > 0)
        <button onclick="markAllAsRead()" class="px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-lg hover:bg-purple-700">
            Tandai Semua Sudah Dibaca
        </button>
        @endif
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
        @forelse($notifications as $notification)
        <div class="border-b border-gray-200 dark:border-gray-700 last:border-b-0 {{ $notification->is_read ? 'bg-white dark:bg-gray-800' : 'bg-purple-50 dark:bg-purple-900/20' }} hover:bg-gray-50 dark:hover:bg-gray-700 transition">
            <a href="{{ $notification->data['url'] ?? '#' }}" 
               onclick="event.preventDefault(); markAsReadAndRedirect({{ $notification->id }}, '{{ $notification->data['url'] ?? '#' }}')"
               class="block p-6">
                <div class="flex items-start gap-4">
                    <!-- Icon -->
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center text-2xl
                            {{ $notification->data['passed'] ?? false ? 'bg-green-100 dark:bg-green-900' : 'bg-blue-100 dark:bg-blue-900' }}">
                            {{ $notification->data['passed'] ?? false ? '🎉' : '📝' }}
                        </div>
                    </div>
                    
                    <!-- Content -->
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between mb-1">
                            <h3 class="text-base font-semibold text-gray-900 dark:text-white">
                                {{ $notification->data['title'] ?? 'Notifikasi' }}
                            </h3>
                            @if(!$notification->is_read)
                            <span class="ml-2 flex-shrink-0">
                                <div class="w-2 h-2 bg-purple-600 rounded-full"></div>
                            </span>
                            @endif
                        </div>
                        
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">
                            {{ $notification->data['message'] ?? '' }}
                        </p>
                        
                        @if(isset($notification->data['score']))
                        <div class="flex items-center gap-4 text-sm">
                            <span class="font-semibold {{ $notification->data['passed'] ?? false ? 'text-green-600 dark:text-green-400' : 'text-gray-600 dark:text-gray-400' }}">
                                Skor: {{ $notification->data['score'] }}%
                            </span>
                            @if($notification->data['passed'] ?? false)
                            <span class="px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 dark:bg-green-900 dark:text-green-300 rounded-full">
                                ✓ Lulus
                            </span>
                            @endif
                        </div>
                        @endif
                        
                        <p class="text-xs text-gray-400 dark:text-gray-500 mt-2">
                            {{ $notification->created_at->diffForHumans() }}
                        </p>
                    </div>
                </div>
            </a>
        </div>
        @empty
        <div class="p-12 text-center">
            <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
            </svg>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Tidak Ada Notifikasi</h3>
            <p class="text-gray-600 dark:text-gray-400">Anda belum memiliki notifikasi</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($notifications->hasPages())
    <div class="mt-6">
        {{ $notifications->links() }}
    </div>
    @endif
</div>

<script>
function markAsReadAndRedirect(notificationId, url) {
    fetch(`/notifications/${notificationId}/read`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && url && url !== '#') {
            window.location.href = url;
        }
    })
    .catch(error => console.error('Error:', error));
}

function markAllAsRead() {
    fetch('/notifications/read-all', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => console.error('Error:', error));
}
</script>
@endsection