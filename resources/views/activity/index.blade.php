@extends('layouts.app')

@section('title', 'Activity')

@section('content')
<style>
    /* Gradient Background */
    .activity-gradient {
        background: linear-gradient(135deg, #67d7cc 0%, #5fc3c9 25%, #4fc3be 50%, #6ad6c3 75%, #88e5a8 100%);
        min-height: 100vh;
        position: relative;
        overflow: hidden;
    }

    /* Decorative Stars */
    .star {
        position: absolute;
        color: #ffd700;
        font-size: 24px;
        animation: twinkle 3s infinite ease-in-out;
        pointer-events: none;
    }

    @keyframes twinkle {
        0%, 100% { opacity: 1; transform: scale(1) rotate(0deg); }
        50% { opacity: 0.5; transform: scale(0.8) rotate(180deg); }
    }

    /* Header Section - ENLARGED */
    .activity-header-section {
        background: white;
        border-radius: 24px;
        padding: 32px 40px;
        margin-bottom: 32px;
        box-shadow: 0 6px 24px rgba(0, 0, 0, 0.1);
    }

    .activity-header-section h1 {
        font-size: 32px;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 8px;
    }

    .activity-header-section p {
        font-size: 16px;
        color: #64748b;
        font-weight: 500;
    }

    /* Table Container */
    .table-container {
        background: white;
        border-radius: 24px;
        box-shadow: 0 6px 24px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    /* Modern Table - ENLARGED */
    .modern-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .modern-table thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .modern-table thead th {
        padding: 20px 24px;
        text-align: left;
        font-size: 12px;
        font-weight: 700;
        color: white;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .modern-table thead th.text-center {
        text-align: center;
    }

    .modern-table tbody tr {
        transition: all 0.3s ease;
        border-bottom: 1px solid #f1f5f9;
    }

    .modern-table tbody tr:last-child {
        border-bottom: none;
    }

    .modern-table tbody tr:hover {
        background: linear-gradient(90deg, #f8fafc 0%, #f1f5f9 100%);
        transform: scale(1.01);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    .modern-table tbody td {
        padding: 20px 24px;
        vertical-align: middle;
    }

    /* Quiz Title - ENLARGED */
    .quiz-title {
        font-size: 16px;
        font-weight: 700;
        color: #1e293b;
        line-height: 1.4;
    }

    /* Subject Badge - ENLARGED */
    .subject-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 18px;
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        border-radius: 30px;
        color: white;
        font-weight: 600;
        font-size: 14px;
        box-shadow: 0 4px 12px rgba(251, 191, 36, 0.3);
    }

    .subject-icon {
        font-size: 20px;
    }

    /* Score Display - ENLARGED */
    .score-display {
        font-size: 36px;
        font-weight: 800;
        line-height: 1;
        text-align: center;
    }

    .score-passed {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .score-failed {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    /* Correct Answers - ENLARGED */
    .correct-answers {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 9px 16px;
        background: #f1f5f9;
        border-radius: 14px;
        font-weight: 700;
        color: #1e293b;
        font-size: 15px;
    }

    .correct-answers svg {
        width: 20px;
        height: 20px;
    }

    /* Status Badge - ENLARGED */
    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 10px 20px;
        border-radius: 30px;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .status-passed {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        color: white;
    }

    .status-failed {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        color: white;
    }

    .status-other {
        background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
        color: #1e293b;
    }

    /* Date Display - ENLARGED */
    .date-display {
        font-size: 15px;
        font-weight: 600;
        color: #1e293b;
        line-height: 1.4;
    }

    .time-display {
        font-size: 13px;
        color: #64748b;
        margin-top: 3px;
    }

    /* Review Button - ENLARGED */
    .review-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 24px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 30px;
        font-weight: 700;
        font-size: 14px;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    }

    .review-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
    }

    .review-btn svg {
        width: 18px;
        height: 18px;
    }

    /* Empty State - ENLARGED */
    .empty-state {
        background: white;
        border-radius: 24px;
        padding: 80px 40px;
        text-align: center;
        box-shadow: 0 6px 24px rgba(0, 0, 0, 0.1);
    }

    .empty-mascot {
        width: 150px;
        height: 150px;
        margin: 0 auto 32px;
        border-radius: 50%;
        background: white;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 80px;
    }

    .empty-title {
        font-size: 28px;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 12px;
    }

    .empty-text {
        font-size: 16px;
        color: #64748b;
        margin-bottom: 32px;
    }

    .explore-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 16px 40px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 50px;
        font-weight: 700;
        font-size: 16px;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    }

    .explore-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
    }

    .explore-btn svg {
        width: 22px;
        height: 22px;
    }

    /* Pagination */
    .pagination-container {
        margin-top: 32px;
    }

    /* Dark Mode Support */
    .dark .activity-header-section,
    .dark .table-container,
    .dark .empty-state {
        background: #1e293b;
        color: white;
    }

    .dark .quiz-title,
    .dark .date-display,
    .dark .empty-title {
        color: white;
    }

    .dark .time-display,
    .dark .empty-text {
        color: #94a3b8;
    }

    .dark .modern-table tbody tr:hover {
        background: linear-gradient(90deg, #334155 0%, #475569 100%);
    }

    .dark .correct-answers {
        background: #334155;
        color: white;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .activity-header-section {
            padding: 24px;
        }

        .activity-header-section h1 {
            font-size: 26px;
        }

        .activity-header-section p {
            font-size: 14px;
        }

        .table-container {
            overflow-x: auto;
        }

        .modern-table {
            min-width: 800px;
        }

        .modern-table thead th,
        .modern-table tbody td {
            padding: 16px 18px;
        }

        .score-display {
            font-size: 30px;
        }

        .empty-state {
            padding: 60px 24px;
        }

        .empty-mascot {
            width: 120px;
            height: 120px;
            font-size: 65px;
        }

        .empty-title {
            font-size: 24px;
        }

        .star {
            font-size: 20px;
        }
    }
</style>

<div class="activity-gradient">
    <!-- Decorative Stars - ENLARGED -->
    <div class="star" style="top: 8%; left: 5%; animation-delay: 0s;">❄️</div>
    <div class="star" style="top: 12%; right: 10%; animation-delay: 0.5s;">⭐</div>
    <div class="star" style="top: 30%; left: 15%; animation-delay: 1s;">⭐</div>
    <div class="star" style="bottom: 15%; left: 10%; animation-delay: 1.5s;">🦋</div>
    <div class="star" style="bottom: 20%; right: 12%; animation-delay: 2s;">❄️</div>
    <div class="star" style="top: 45%; right: 8%; animation-delay: 2.5s;">🦋</div>
    <div class="star" style="top: 65%; left: 18%; animation-delay: 0.8s;">⭐</div>

    <div class="container mx-auto px-4 py-8">
        <!-- Header Section -->
        <div class="activity-header-section">
            <h1>📊 Riwayat Aktivitas Quiz</h1>
            <p>Lihat semua quiz yang telah Anda kerjakan dan tingkatkan prestasimu! 🚀</p>
        </div>

        @if($attempts->count() > 0)
        <!-- Table Container -->
        <div class="table-container">
            <div class="overflow-x-auto">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>📝 Quiz</th>
                            <th>📚 Mata Pelajaran</th>
                            <th class="text-center">🎯 Skor</th>
                            <th class="text-center">✅ Benar</th>
                            <th class="text-center">🏆 Status</th>
                            <th>📅 Tanggal</th>
                            <th class="text-center">🔍 Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($attempts as $attempt)
                        <tr>
                            <td>
                                <div class="quiz-title">{{ $attempt->quiz->title }}</div>
                            </td>
                            <td>
                                <div class="subject-badge">
                                    <span class="subject-icon">{{ $attempt->quiz->subject->icon }}</span>
                                    <span>{{ $attempt->quiz->subject->name }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="score-display {{ $attempt->isPassed() ? 'score-passed' : 'score-failed' }}">
                                    {{ $attempt->score }}
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="correct-answers">
                                    <svg fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $attempt->correct_answers }}/{{ $attempt->total_questions }}
                                </div>
                            </td>
                            <td class="text-center">
                                @if($attempt->status === 'completed')
                                <span class="status-badge {{ $attempt->isPassed() ? 'status-passed' : 'status-failed' }}">
                                    {{ $attempt->isPassed() ? '🎉 Lulus' : '💪 Coba Lagi' }}
                                </span>
                                @else
                                <span class="status-badge status-other">
                                    {{ ucfirst($attempt->status) }}
                                </span>
                                @endif
                            </td>
                            <td>
                                <div class="date-display">
                                    {{ $attempt->finished_at ? $attempt->finished_at->format('d M Y') : '-' }}
                                </div>
                                <div class="time-display">
                                    {{ $attempt->finished_at ? $attempt->finished_at->format('H:i') : '-' }}
                                </div>
                            </td>
                            <td class="text-center">
                                @if($attempt->status === 'completed')
                                <a href="{{ route('quiz.review', [$attempt->quiz, $attempt]) }}" class="review-btn">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    Review
                                </a>
                                @else
                                <span style="color: #cbd5e1; font-size: 14px;">-</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div class="pagination-container">
            {{ $attempts->links() }}
        </div>
        @else
        <!-- Empty State -->
        <div class="empty-state">
            <div class="empty-mascot">
                🦉
            </div>
            <div class="empty-title">Belum Ada Aktivitas Quiz!</div>
            <p class="empty-text">Yuk mulai petualangan belajarmu dan taklukkan semua quiz! 🚀</p>
            <a href="{{ route('subjects.index') }}" class="explore-btn">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
                Jelajahi Quiz Sekarang
            </a>
        </div>
        @endif
    </div>
</div>
@endsection