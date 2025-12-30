@extends('layouts.app')

@section('title', 'Mata Pelajaran')

@section('content')
<style>
    /* Gradient Background */
    .subjects-gradient {
        background: linear-gradient(135deg, #67d7cc 0%, #5fc3c9 25%, #4fc3be 50%, #6ad6c3 75%, #88e5a8 100%);
        min-height: 100vh;
        position: relative;
        overflow: hidden;
    }

    /* Decorative Stars - ENLARGED */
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

    /* Floating Animation for Stars */
    .star-float {
        animation: float 6s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(180deg); }
    }

    /* Header Section - ENLARGED */
    .subjects-header {
        background: white;
        border-radius: 24px;
        padding: 32px 40px;
        margin-bottom: 32px;
        box-shadow: 0 6px 24px rgba(0, 0, 0, 0.1);
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .subjects-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, #667eea 0%, #764ba2 33%, #f093fb 66%, #fbbf24 100%);
    }

    .subjects-header h1 {
        font-size: 32px;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 8px;
    }

    .subjects-header p {
        font-size: 16px;
        color: #64748b;
        font-weight: 500;
    }

    /* Subject Card - ENLARGED */
    .subject-card {
        background: white;
        border-radius: 24px;
        padding: 32px;
        box-shadow: 0 6px 24px rgba(0, 0, 0, 0.1);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
        text-decoration: none;
        display: block;
        height: 100%;
    }

    .subject-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: var(--subject-color);
        transition: height 0.3s ease;
    }

    .subject-card:hover {
        transform: translateY(-12px) scale(1.02);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
    }

    .subject-card:hover::before {
        height: 100%;
        opacity: 0.1;
    }

    /* Subject Icon Container - ENLARGED */
    .subject-icon-container {
        width: 90px;
        height: 90px;
        border-radius: 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        background: var(--subject-color);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        margin-bottom: 24px;
        transition: all 0.3s ease;
        position: relative;
    }

    .subject-card:hover .subject-icon-container {
        transform: scale(1.1) rotate(5deg);
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.25);
    }

    /* Sparkle Effect */
    .subject-icon-container::after {
        content: '✨';
        position: absolute;
        top: -10px;
        right: -10px;
        font-size: 24px;
        opacity: 0;
        transition: all 0.3s ease;
    }

    .subject-card:hover .subject-icon-container::after {
        opacity: 1;
        transform: rotate(20deg);
    }

    /* Quiz Count Badge - ENLARGED */
    .quiz-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 20px;
        border-radius: 30px;
        font-size: 14px;
        font-weight: 700;
        background: var(--subject-color);
        color: white;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
    }

    .subject-card:hover .quiz-badge {
        transform: scale(1.1);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
    }

    .quiz-badge svg {
        width: 18px;
        height: 18px;
    }

    /* Subject Info */
    .subject-info {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 20px;
    }

    /* Subject Title - ENLARGED */
    .subject-title {
        font-size: 24px;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 12px;
        line-height: 1.3;
    }

    /* Subject Description - ENLARGED */
    .subject-description {
        font-size: 15px;
        color: #64748b;
        line-height: 1.6;
        margin-bottom: 24px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 48px;
    }

    /* Start Button - ENLARGED */
    .start-learning-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 14px 28px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 50px;
        font-weight: 700;
        font-size: 15px;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        position: relative;
        overflow: hidden;
    }

    .start-learning-btn::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }

    .subject-card:hover .start-learning-btn::before {
        width: 300px;
        height: 300px;
    }

    .start-learning-btn svg {
        width: 20px;
        height: 20px;
        transition: transform 0.3s ease;
    }

    .subject-card:hover .start-learning-btn svg {
        transform: translateX(5px);
    }

    /* Grid Layout - ENLARGED */
    .subjects-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 32px;
    }

    /* Stats Section - ENLARGED */
    .stats-section {
        background: white;
        border-radius: 24px;
        padding: 24px 32px;
        margin-bottom: 32px;
        box-shadow: 0 6px 24px rgba(0, 0, 0, 0.1);
        display: flex;
        justify-content: space-around;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .stat-item {
        text-align: center;
    }

    .stat-value {
        font-size: 36px;
        font-weight: 800;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        line-height: 1;
        margin-bottom: 8px;
    }

    .stat-label {
        font-size: 14px;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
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
    }

    /* Dark Mode */
    .dark .subject-card,
    .dark .subjects-header,
    .dark .stats-section,
    .dark .empty-state {
        background: #1e293b;
    }

    .dark .subject-title,
    .dark .subjects-header h1,
    .dark .empty-title {
        color: white;
    }

    .dark .subject-description,
    .dark .subjects-header p,
    .dark .stat-label,
    .dark .empty-text {
        color: #94a3b8;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .subjects-header {
            padding: 24px;
        }

        .subjects-header h1 {
            font-size: 26px;
        }

        .subjects-header p {
            font-size: 14px;
        }

        .subjects-grid {
            grid-template-columns: 1fr;
            gap: 24px;
        }

        .subject-card {
            padding: 24px;
        }

        .subject-icon-container {
            width: 70px;
            height: 70px;
            font-size: 38px;
        }

        .subject-title {
            font-size: 20px;
        }

        .stats-section {
            padding: 20px;
        }

        .stat-value {
            font-size: 28px;
        }

        .stat-label {
            font-size: 12px;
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

    /* Pulse Animation for Featured Subject */
    @keyframes pulse-glow {
        0%, 100% {
            box-shadow: 0 6px 24px rgba(0, 0, 0, 0.1);
        }
        50% {
            box-shadow: 0 8px 35px rgba(102, 126, 234, 0.3);
        }
    }

    .subject-card.featured {
        animation: pulse-glow 2s ease-in-out infinite;
    }
</style>

<div class="subjects-gradient">
    <!-- Decorative Stars - ENLARGED -->
    <div class="star" style="top: 8%; left: 5%; animation-delay: 0s;">⭐</div>
    <div class="star star-float" style="top: 12%; right: 10%; animation-delay: 0.5s;">⭐</div>
    <div class="star" style="top: 25%; left: 15%; animation-delay: 1s;">🦋</div>
    <div class="star star-float" style="bottom: 15%; left: 8%; animation-delay: 1.5s;">⭐</div>
    <div class="star" style="bottom: 25%; right: 12%; animation-delay: 2s;">⭐</div>
    <div class="star star-float" style="top: 45%; right: 8%; animation-delay: 2.5s;">🦋</div>
    <div class="star" style="top: 60%; left: 18%; animation-delay: 0.8s;">⭐</div>
    <div class="star star-float" style="top: 18%; left: 40%; animation-delay: 1.8s;">⭐</div>

    <div class="container mx-auto px-4 py-8">
        <!-- Header Section -->
        <div class="subjects-header">
            <h1>📚 Jelajahi Mata Pelajaran</h1>
            <p>Pilih mata pelajaran dan mulai petualangan belajar yang menyenangkan! 🚀</p>
        </div>

        @if($subjects->count() > 0)
        <!-- Stats Section -->
        <div class="stats-section">
            <div class="stat-item">
                <div class="stat-value">{{ $subjects->count() }}</div>
                <div class="stat-label">📚 Mata Pelajaran</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">{{ $subjects->sum('active_quizzes_count') }}</div>
                <div class="stat-label">📝 Total Quiz</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">∞</div>
                <div class="stat-label">🎯 Peluang Belajar</div>
            </div>
        </div>

        <!-- Subjects Grid -->
        <div class="subjects-grid">
            @foreach($subjects as $subject)
            <a href="{{ route('subjects.show', $subject) }}" class="subject-card" style="--subject-color: {{ $subject->color }}">
                <div class="subject-info">
                    <div class="subject-icon-container" style="background: {{ $subject->color }}20;">
                        {{ $subject->icon }}
                    </div>
                    <div class="quiz-badge" style="background: {{ $subject->color }};">
                        <svg fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"/>
                        </svg>
                        {{ $subject->active_quizzes_count }} Quiz
                    </div>
                </div>

                <h2 class="subject-title">{{ $subject->name }}</h2>
                <p class="subject-description">{{ $subject->description }}</p>

                <div class="start-learning-btn">
                    <span>Mulai Belajar</span>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </div>
            </a>
            @endforeach
        </div>
        @else
        <!-- Empty State -->
        <div class="empty-state">
            <div class="empty-mascot">
                🦉
            </div>
            <div class="empty-title">Belum Ada Mata Pelajaran</div>
            <p class="empty-text">Mata pelajaran akan segera tersedia. Nantikan update selanjutnya! 🎓</p>
        </div>
        @endif
    </div>
</div>
@endsection