<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Quiz Interaktif')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Inter', sans-serif;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        /* ========== HORIZONTAL NAVIGATION STYLES ========== */
        .nav-container {
            background: white;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .nav-link {
            position: relative;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            color: #64748b;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .nav-link:hover {
            color: #667eea;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            transform: translateY(-2px);
        }

        .nav-link.active {
            color: white;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .nav-link.active:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
        }

        .nav-link svg {
            width: 20px;
            height: 20px;
        }

        /* Logo Styles */
        .logo-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 800;
            font-size: 24px;
        }

        /* Mobile Menu */
        .mobile-menu {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border-top: 1px solid #f1f5f9;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            padding: 16px;
        }

        .mobile-menu.active {
            display: block;
        }

        .mobile-menu .nav-link {
            width: 100%;
            margin-bottom: 8px;
        }

        /* Notification Badge */
        .notification-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            min-width: 20px;
            height: 20px;
            padding: 0 6px;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            border-radius: 10px;
            font-size: 11px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(245, 87, 108, 0.4);
        }

        /* Icon Buttons */
        .icon-btn {
            position: relative;
            padding: 10px;
            border-radius: 12px;
            color: #64748b;
            transition: all 0.3s ease;
            cursor: pointer;
            background: transparent;
            border: none;
        }

        .icon-btn:hover {
            color: #667eea;
            background: rgba(102, 126, 234, 0.1);
            transform: scale(1.05);
        }

        .icon-btn svg {
            width: 22px;
            height: 22px;
        }

        /* User Avatar */
        .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .user-avatar:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
        }

        /* Dropdown Styles */
        .dropdown-menu {
            position: absolute;
            right: 0;
            top: calc(100% + 8px);
            background: white;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
            min-width: 200px;
            padding: 8px;
            display: none;
            z-index: 100;
        }

        .dropdown-menu.active {
            display: block;
            animation: dropdownFade 0.3s ease;
        }

        @keyframes dropdownFade {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dropdown-item {
            display: block;
            padding: 10px 16px;
            border-radius: 10px;
            color: #1e293b;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .dropdown-item:hover {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            color: #667eea;
        }

        .dropdown-divider {
            height: 1px;
            background: #f1f5f9;
            margin: 8px 0;
        }

        /* Admin Badge */
        .admin-badge {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: white;
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 700;
            margin-left: 8px;
            box-shadow: 0 2px 8px rgba(251, 191, 36, 0.3);
        }

        /* ========== DARK MODE STYLES ========== */
        body.dark-mode {
            background-color: #1a202c !important;
            color: #e2e8f0 !important;
        }

        body.dark-mode .nav-container {
            background: #2d3748 !important;
            border-bottom: 1px solid #374151;
        }

        body.dark-mode .nav-link {
            color: #cbd5e1;
        }

        body.dark-mode .nav-link:hover {
            color: white;
        }

        body.dark-mode .mobile-menu {
            background: #2d3748 !important;
            border-top-color: #374151;
        }

        body.dark-mode .dropdown-menu {
            background: #2d3748 !important;
            border: 1px solid #374151;
        }

        body.dark-mode .dropdown-item {
            color: #e2e8f0;
        }

        body.dark-mode .dropdown-divider {
            background: #374151;
        }

        body.dark-mode .bg-gray-50 { background-color: #1a202c !important; }
        body.dark-mode .bg-white { background-color: #2d3748 !important; }
        body.dark-mode .bg-gray-100 { background-color: #374151 !important; }
        body.dark-mode .bg-gray-800 { background-color: #1e293b !important; }
        body.dark-mode .text-gray-900 { color: #f1f5f9 !important; }
        body.dark-mode .text-gray-700 { color: #cbd5e1 !important; }
        body.dark-mode .text-gray-500 { color: #94a3b8 !important; }
        body.dark-mode .text-gray-400 { color: #64748b !important; }
        body.dark-mode .border-gray-200 { border-color: #374151 !important; }
        body.dark-mode .divide-gray-100 > * { border-color: #374151 !important; }
        body.dark-mode .hover\:bg-gray-100:hover { background-color: #374151 !important; }
        body.dark-mode .bg-green-50 { background-color: #064e3b !important; }
        body.dark-mode .text-green-800 { color: #86efac !important; }
        body.dark-mode .border-green-300 { border-color: #166534 !important; }
        body.dark-mode .bg-red-50 { background-color: #7f1d1d !important; }
        body.dark-mode .text-red-800 { color: #fca5a5 !important; }
        body.dark-mode .border-red-300 { border-color: #991b1b !important; }
        body.dark-mode #dark-mode-toggle::before { content: "☀️ "; }
        body:not(.dark-mode) #dark-mode-toggle::before { content: "🌙 "; }

        /* Alert Styles */
        .alert {
            border-radius: 12px;
            padding: 14px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 20px;
        }

        .alert svg {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .desktop-nav {
                display: none;
            }

            .logo-text {
                font-size: 20px;
            }
        }

        @media (min-width: 1025px) {
            .mobile-toggle {
                display: none;
            }
        }
    </style>
</head>
<body class="bg-gray-50">
    
    <!-- Horizontal Navigation Bar -->
    <nav class="nav-container">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Logo & Navigation Links -->
                <div class="flex items-center gap-8">
                    <!-- Logo -->
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                        <span class="logo-text">📚 QuizMaster</span>
                    </a>

                    <!-- Desktop Navigation -->
                    <div class="desktop-nav hidden lg:flex items-center gap-2">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <svg fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 10a8 8 0 018-8v8h8a8 8 0 11-16 0z"></path>
                                <path d="M12 2.252A8.014 8.014 0 0117.748 8H12V2.252z"></path>
                            </svg>
                            <span>Dashboard</span>
                        </a>

                        <a href="{{ route('activity.index') }}" class="nav-link {{ request()->routeIs('activity.*') ? 'active' : '' }}">
                            <svg fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                            </svg>
                            <span>Activity</span>
                        </a>

                        <a href="{{ route('subjects.index') }}" class="nav-link {{ request()->routeIs('subjects.*') ? 'active' : '' }}">
                            <svg fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"></path>
                            </svg>
                            <span>Mata Pelajaran</span>
                        </a>

                        <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">
                            <svg fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                            </svg>
                            <span>Tentang</span>
                        </a>

                        @if(auth()->user()->isAdmin())
                        <div class="relative" id="admin-menu-container">
                            <button class="nav-link" id="admin-menu-btn">
                                <svg fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"/>
                                </svg>
                                <span>Admin</span>
                                <span class="admin-badge">ADMIN</span>
                                <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </button>
                            <div class="dropdown-menu" id="admin-dropdown">
                                <a href="{{ route('admin.subjects.index') }}" class="dropdown-item">
                                    📚 Kelola Mata Pelajaran
                                </a>
                                <a href="{{ route('admin.quizzes.index') }}" class="dropdown-item">
                                    📝 Kelola Quiz
                                </a>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Right Side Actions -->
                <div class="flex items-center gap-3">
                    <!-- Notification Button -->
                    <div class="relative">
                        <button type="button" id="notification-button" class="icon-btn">
                            <svg fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"></path>
                            </svg>
                            @php
                                $unreadCount = auth()->user()->unreadNotifications()->count();
                            @endphp
                            @if($unreadCount > 0)
                            <span class="notification-badge">{{ $unreadCount }}</span>
                            @endif
                        </button>
                        
                        <div class="dropdown-menu" id="notification-dropdown" style="width: 350px; max-height: 450px; overflow-y: auto;">
                            <div style="padding: 12px 16px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center;">
                                <h3 style="font-weight: 700; font-size: 15px;">Notifikasi</h3>
                                @if($unreadCount > 0)
                                <button onclick="markAllAsRead()" style="color: #667eea; font-size: 12px; font-weight: 600;">
                                    Tandai sudah dibaca
                                </button>
                                @endif
                            </div>
                            
                            <div id="notification-list">
                                @php
                                    $notifications = auth()->user()->notifications()->latest()->take(10)->get();
                                @endphp
                                
                                @forelse($notifications as $notification)
                                <div class="dropdown-item" style="border-bottom: 1px solid #f1f5f9; padding: 12px 16px; cursor: pointer;" 
                                     onclick="markAsReadAndRedirect({{ $notification->id }}, '{{ $notification->data['url'] ?? '#' }}')">
                                    <div style="display: flex; gap: 12px;">
                                        <div style="flex-shrink: 0; margin-top: 4px;">
                                            @if(!$notification->is_read)
                                            <div style="width: 8px; height: 8px; background: #667eea; border-radius: 50%;"></div>
                                            @else
                                            <div style="width: 8px; height: 8px; background: #cbd5e1; border-radius: 50%;"></div>
                                            @endif
                                        </div>
                                        <div style="flex: 1;">
                                            <p style="font-weight: 600; font-size: 13px; margin-bottom: 4px;">
                                                {{ $notification->data['title'] ?? 'Notifikasi' }}
                                            </p>
                                            <p style="font-size: 12px; color: #64748b; margin-bottom: 4px;">
                                                {{ $notification->data['message'] ?? '' }}
                                            </p>
                                            <p style="font-size: 11px; color: #94a3b8;">
                                                {{ $notification->created_at->diffForHumans() }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <div style="padding: 40px 20px; text-align: center;">
                                    <svg style="width: 48px; height: 48px; margin: 0 auto 12px; color: #cbd5e1;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                                    </svg>
                                    <p style="font-size: 13px; color: #94a3b8;">Tidak ada notifikasi</p>
                                </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- User Menu -->
                    <div class="relative">
                        <button type="button" id="user-menu-button" class="user-avatar">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </button>
                        
                        <div class="dropdown-menu" id="user-dropdown">
                            <div style="padding: 12px 16px; border-bottom: 1px solid #f1f5f9;">
                                <p style="font-weight: 700; font-size: 14px; margin-bottom: 2px;">{{ auth()->user()->name }}</p>
                                <p style="font-size: 12px; color: #64748b;">{{ auth()->user()->email }}</p>
                            </div>
                            <div style="padding: 8px;">
                                <a href="{{ route('profile') }}" class="dropdown-item">
                                    👤 Profil
                                </a>
                                <button type="button" id="dark-mode-toggle" class="dropdown-item" style="width: 100%; text-align: left; border: none; background: none; cursor: pointer;">
                                    Dark Mode
                                </button>
                            </div>
                            <div class="dropdown-divider"></div>
                            <div style="padding: 8px;">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item" style="width: 100%; text-align: left; color: #ef4444; border: none; background: none; cursor: pointer;">
                                        🚪 Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Mobile Menu Toggle -->
                    <button type="button" id="mobile-toggle" class="icon-btn mobile-toggle lg:hidden">
                        <svg fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div class="mobile-menu" id="mobile-menu">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg fill="currentColor" viewBox="0 0 20 20">
                    <path d="M2 10a8 8 0 018-8v8h8a8 8 0 11-16 0z"></path>
                    <path d="M12 2.252A8.014 8.014 0 0117.748 8H12V2.252z"></path>
                </svg>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('activity.index') }}" class="nav-link {{ request()->routeIs('activity.*') ? 'active' : '' }}">
                <svg fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                </svg>
                <span>Activity</span>
            </a>

            <a href="{{ route('subjects.index') }}" class="nav-link {{ request()->routeIs('subjects.*') ? 'active' : '' }}">
                <svg fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"></path>
                </svg>
                <span>Mata Pelajaran</span>
            </a>

            <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">
                <svg fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                </svg>
                <span>Tentang</span>
            </a>

            @if(auth()->user()->isAdmin())
            <div style="margin-top: 16px; padding-top: 16px; border-top: 1px solid #f1f5f9;">
                <p style="font-size: 12px; color: #94a3b8; font-weight: 700; margin-bottom: 8px; padding-left: 20px;">ADMIN</p>
                <a href="{{ route('admin.subjects.index') }}" class="nav-link">
                    📚 Kelola Mata Pelajaran
                </a>
                <a href="{{ route('admin.quizzes.index') }}" class="nav-link">
                    📝 Kelola Quiz
                </a>
            </div>
            @endif
        </div>
    </nav>

    <!-- Main Content -->
    <div class="w-full">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            @if(session('success'))
            <div class="alert" style="background: #dcfce7; border: 2px solid #86efac; color: #166534;">
                <svg fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
            @endif
            
            @if(session('error'))
            <div class="alert" style="background: #fee2e2; border: 2px solid #fca5a5; color: #991b1b;">
                <svg fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <span>{{ session('error') }}</span>
            </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script>
        // Mobile Menu Toggle
        const mobileToggle = document.getElementById('mobile-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        if (mobileToggle && mobileMenu) {
            mobileToggle.addEventListener('click', function(e) {
                e.stopPropagation();
                mobileMenu.classList.toggle('active');
            });

            document.addEventListener('click', function(e) {
                if (!mobileToggle.contains(e.target) && !mobileMenu.contains(e.target)) {
                    mobileMenu.classList.remove('active');
                }
            });
        }

        // Dropdown functionality
        function setupDropdown(buttonId, dropdownId) {
            const button = document.getElementById(buttonId);
            const dropdown = document.getElementById(dropdownId);
            
            if (button && dropdown) {
                button.addEventListener('click', function(e) {
                    e.stopPropagation();
                    // Close all other dropdowns
                    document.querySelectorAll('.dropdown-menu').forEach(d => {
                        if (d !== dropdown) d.classList.remove('active');
                    });
                    dropdown.classList.toggle('active');
                });

                document.addEventListener('click', function(e) {
                    if (!button.contains(e.target) && !dropdown.contains(e.target)) {
                        dropdown.classList.remove('active');
                    }
                });
            }
        }

        // Setup all dropdowns
        setupDropdown('notification-button', 'notification-dropdown');
        setupDropdown('user-menu-button', 'user-dropdown');
        setupDropdown('admin-menu-btn', 'admin-dropdown');

        // Notification functions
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
                if (data.success) {
                    updateNotificationBadge();
                    if (url && url !== '#') window.location.href = url;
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
                if (data.success) location.reload();
            })
            .catch(error => console.error('Error:', error));
        }

        function updateNotificationBadge() {
            const badge = document.querySelector('.notification-badge');
            if (badge) {
                let count = parseInt(badge.textContent) - 1;
                if (count <= 0) {
                    badge.remove();
                } else {
                    badge.textContent = count;
                }
            }
        }

        // Dark Mode
        const darkModeToggle = document.getElementById('dark-mode-toggle');
        
        function enableDarkMode() {
            document.body.classList.add('dark-mode');
            localStorage.setItem('darkMode', 'enabled');
        }
        
        function disableDarkMode() {
            document.body.classList.remove('dark-mode');
            localStorage.setItem('darkMode', 'disabled');
        }
        
        const savedDarkMode = localStorage.getItem('darkMode');
        if (savedDarkMode === 'enabled') {
            enableDarkMode();
        }
        
        if (darkModeToggle) {
            darkModeToggle.addEventListener('click', function(e) {
                e.preventDefault();
                const darkMode = localStorage.getItem('darkMode');
                if (darkMode !== 'enabled') {
                    enableDarkMode();
                    showToast('🌙 Dark mode diaktifkan', 'success');
                } else {
                    disableDarkMode();
                    showToast('☀️ Light mode diaktifkan', 'success');
                }
            });
        }
        
        function showToast(message, type = 'success') {
            const toast = document.createElement('div');
            toast.style.cssText = `
                position: fixed;
                top: 80px;
                right: 20px;
                z-index: 9999;
                background: ${type === 'success' ? 'linear-gradient(135deg, #43e97b 0%, #38f9d7 100%)' : 'linear-gradient(135deg, #fa709a 0%, #fee140 100%)'};
                color: white;
                padding: 14px 20px;
                border-radius: 12px;
                box-shadow: 0 4px 15px rgba(0,0,0,0.2);
                font-weight: 600;
                font-size: 14px;
                transform: translateX(400px);
                opacity: 0;
                transition: all 0.3s ease;
            `;
            toast.textContent = message;
            
            document.body.appendChild(toast);
            
            setTimeout(() => {
                toast.style.transform = 'translateX(0)';
                toast.style.opacity = '1';
            }, 10);
            
            setTimeout(() => {
                toast.style.transform = 'translateX(400px)';
                toast.style.opacity = '0';
                setTimeout(() => {
                    if (document.body.contains(toast)) {
                        document.body.removeChild(toast);
                    }
                }, 300);
            }, 3000);
        }
    </script>
    @stack('scripts')
</body>
</html>