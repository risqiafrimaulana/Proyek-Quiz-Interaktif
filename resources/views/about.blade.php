@extends('layouts.app')

@section('title', 'Tentang Pengembang')

@section('content')
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .about-wrapper {
        min-height: 100vh;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 60px 20px;
    }

    .content-container {
        max-width: 1400px;
        margin: 0 auto;
    }

    .header-section {
        text-align: center;
        color: white;
        margin-bottom: 60px;
    }

    .header-section h1 {
        font-size: 48px;
        font-weight: 800;
        margin-bottom: 12px;
        text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    }

    .header-section p {
        font-size: 20px;
        opacity: 0.95;
    }

    .team-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 40px;
        margin-bottom: 60px;
    }

    .member-card {
        background: white;
        border-radius: 20px;
        padding: 40px 30px;
        text-align: center;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
        position: relative;
    }

    .member-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #667eea, #764ba2);
        border-radius: 20px 20px 0 0;
    }

    .member-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 30px 80px rgba(0, 0, 0, 0.3);
    }

    .image-section {
        width: 150px;
        height: 150px;
        margin: 0 auto 25px;
        position: relative;
    }

    .image-wrapper {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        overflow: hidden;
        border: 5px solid #667eea;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .member-card:hover .image-wrapper {
        transform: scale(1.05);
        border-color: #764ba2;
    }

    .member-photo {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .initial-avatar {
        font-size: 60px;
        font-weight: bold;
        color: white;
        text-transform: uppercase;
    }

    .upload-section {
        margin-top: 15px;
    }

    .upload-btn {
        display: inline-block;
        padding: 8px 20px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        border: none;
        transition: all 0.3s ease;
    }

    .upload-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }

    .file-input {
        display: none;
    }

    .info-name {
        font-size: 26px;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 8px;
    }

    .info-role {
        font-size: 16px;
        color: #667eea;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .info-nim {
        font-size: 14px;
        color: #64748b;
        margin-bottom: 20px;
    }

    .info-bio {
        font-size: 14px;
        color: #64748b;
        line-height: 1.6;
        margin-bottom: 25px;
        font-style: italic;
    }

    .skills-list {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        justify-content: center;
        margin-bottom: 25px;
    }

    .skill-item {
        padding: 8px 16px;
        background: #f1f5f9;
        color: #667eea;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .skill-item:hover {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        transform: translateY(-2px);
    }

    .socials-section {
        display: flex;
        gap: 12px;
        justify-content: center;
    }

    .social-icon {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        color: white;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .social-icon:hover {
        transform: translateY(-3px) scale(1.1);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
    }

    .social-icon svg {
        width: 20px;
        height: 20px;
    }

    .icon-github { background: #333; }
    .icon-instagram { 
        background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%); 
    }
    .icon-email { background: #ea4335; }

    .app-info-section {
        background: white;
        border-radius: 20px;
        padding: 50px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
    }

    .app-info-section h2 {
        font-size: 36px;
        font-weight: 800;
        color: #1e293b;
        text-align: center;
        margin-bottom: 20px;
    }

    .app-description {
        font-size: 16px;
        color: #64748b;
        line-height: 1.8;
        text-align: center;
        max-width: 900px;
        margin: 0 auto 40px;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
    }

    .feature-box {
        background: linear-gradient(135deg, #667eea, #764ba2);
        padding: 30px;
        border-radius: 16px;
        color: white;
        text-align: center;
        transition: transform 0.3s ease;
    }

    .feature-box:hover {
        transform: translateY(-5px);
    }

    .feature-emoji {
        font-size: 45px;
        margin-bottom: 15px;
    }

    .feature-heading {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .feature-description {
        font-size: 14px;
        opacity: 0.95;
        line-height: 1.5;
    }

    .alert {
        padding: 15px 20px;
        border-radius: 10px;
        margin-bottom: 20px;
        text-align: center;
        font-weight: 600;
    }

    .alert-success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    @media (max-width: 768px) {
        .header-section h1 {
            font-size: 36px;
        }

        .team-container {
            grid-template-columns: 1fr;
        }

        .app-info-section {
            padding: 30px 20px;
        }

        .features-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="about-wrapper">
    <div class="content-container">
        <!-- Header -->
        <div class="header-section">
            <h1>🔧 Team Developer Proyek 🛠️</h1>
            <p> ✨ Aplikasi Quiz-Interaktif ✨ </p>
        </div>

        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

<!-- Team Members -->
<div class="team-container">
    @foreach($members as $member)
    <div class="member-card">
        <div class="image-section">
            <div class="image-wrapper">
                @if($member->photo)
                    <img src="{{ asset('uploads/team/' . $member->photo) }}" alt="{{ $member->name }}">
                @else
                    <img src="{{ asset('images/default-avatar.jpg') }}" alt="Default">
                @endif
            </div>
        </div>

                <!-- Upload Form -->
                <div class="upload-section">
                    <form action="{{ route('about.upload', $member->id) }}" method="POST" enctype="multipart/form-data" id="uploadForm{{ $member->id }}">
                        @csrf
                        <input type="file" name="photo" accept="image/*" class="file-input" id="fileInput{{ $member->id }}" onchange="document.getElementById('uploadForm{{ $member->id }}').submit()">
                        <label for="fileInput{{ $member->id }}" class="upload-btn">
                        </label>
                    </form>
                </div>

                <h3 class="info-name">{{ $member->name }}</h3>
                <p class="info-role">{{ $member->role }}</p>
                <p class="info-nim">NIM: {{ $member->nim }}</p>
                <p class="info-bio">{{ $member->bio }}</p>

                <div class="skills-list">
                    @foreach($member->skills as $skill)
                    <span class="skill-item">{{ $skill }}</span>
                    @endforeach
                </div>

                <div class="socials-section">
                    @if($member->github)
                    <a href="{{ $member->github }}" target="_blank" class="social-icon icon-github" title="GitHub">
                        <svg fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z"/>
                        </svg>
                    </a>
                    @endif

                    @if($member->instagram)
                    <a href="{{ $member->instagram }}" target="_blank" class="social-icon icon-instagram" title="Instagram">
                        <svg fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                    </a>
                    @endif

                    @if($member->email)
                    <a href="mailto:{{ $member->email }}" class="social-icon icon-email" title="Email">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <!-- App Info -->
        <div class="app-info-section">
            <h2>📚 Tentang Quiz Interaktif</h2>
            <p class="app-description">
                Adalah aplikasi quiz interaktif berbasis web yang dirancang untuk membuat proses pembelajaran menjadi lebih menyenangkan dan efektif. 
                Dibangun dengan teknologi Laravel 12, MySQL, dan Tailwind CSS dengan fokus pada user experience yang optimal dan menyenangkan.
            </p>

            <div class="features-grid">
                <div class="feature-box">
                    <div class="feature-emoji">⏱️</div>
                    <div class="feature-heading">Quiz Interaktif</div>
                    <div class="feature-description">Sistem quiz dengan timer countdown dan progress tracking real-time</div>
                </div>
                <div class="feature-box">
                    <div class="feature-emoji">📊</div>
                    <div class="feature-heading">Auto Grading</div>
                    <div class="feature-description">Penilaian otomatis dengan review jawaban dan pembahasan lengkap</div>
                </div>
                <div class="feature-box">
                    <div class="feature-emoji">👨‍💼</div>
                    <div class="feature-heading">Admin Dashboard</div>
                    <div class="feature-description">Panel admin untuk kelola soal, quiz, dan mata pelajaran</div>
                </div>
                <div class="feature-box">
                    <div class="feature-emoji">📱</div>
                    <div class="feature-heading">Responsive Design</div>
                    <div class="feature-description">Tampilan optimal di semua device dengan dark mode support</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection