<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - QuizMaster</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
        }

        /* Matching Gradient Background */
        .gradient-bg {
            background: linear-gradient(135deg, 
                #7DD3C0 0%,
                #88C9E8 25%,
                #A8DADC 50%,
                #C9E4CA 75%,
                #F1E3D3 100%
            );
            animation: gradientShift 15s ease infinite;
            background-size: 200% 200%;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Glassmorphism */
        .glass-card {
            background: rgba(255, 255, 255, 0.35);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.3);
        }

        /* Form Input Styling */
        .form-input {
            background: rgba(255, 255, 255, 0.9);
            border: 2px solid rgba(255, 255, 255, 0.5);
            transition: all 0.3s ease;
        }

        .form-input:focus {
            background: rgba(255, 255, 255, 1);
            border-color: #66BB6A;
            box-shadow: 0 0 0 3px rgba(102, 187, 106, 0.2);
            outline: none;
        }

        /* Button Style */
        .btn-primary {
            background: linear-gradient(135deg, #66BB6A 0%, #43A047 100%);
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(67, 160, 71, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(67, 160, 71, 0.5);
        }

        /* Stars */
        .star {
            position: absolute;
            animation: twinkle 2.5s ease-in-out infinite;
        }

        @keyframes twinkle {
            0%, 100% { opacity: 0.4; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.15); }
        }

        .star-float {
            animation: starFloat 4s ease-in-out infinite;
        }

        @keyframes starFloat {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-8px) rotate(180deg); }
        }

        /* Fade In */
        .fade-in {
            animation: fadeIn 0.8s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Title Text */
        .title-text {
            color: #2C3E50;
            text-shadow: 2px 2px 4px rgba(255, 255, 255, 0.5);
        }
    </style>
</head>
<body class="gradient-bg min-h-screen flex items-center justify-center p-4 relative">
    
    <!-- Floating Stars -->
    <div class="star star-float" style="top: 8%; left: 12%; width: 28px; height: 28px; animation-delay: 0s;">
        <svg viewBox="0 0 24 24" fill="#FFD700" opacity="0.7">
            <path d="M12 2L9.19 8.63L2 9.24L7.46 13.97L5.82 21L12 17.27L18.18 21L16.54 13.97L22 9.24L14.81 8.63L12 2Z"/>
        </svg>
    </div>
    <div class="star" style="top: 18%; right: 10%; width: 30px; height: 30px; animation-delay: 0.5s;">
        <svg viewBox="0 0 24 24" fill="#FFEB3B" opacity="0.8">
            <path d="M12 2L9.19 8.63L2 9.24L7.46 13.97L5.82 21L12 17.27L18.18 21L16.54 13.97L22 9.24L14.81 8.63L12 2Z"/>
        </svg>
    </div>
    <div class="star star-float" style="bottom: 12%; left: 8%; width: 26px; height: 26px; animation-delay: 1s;">
        <svg viewBox="0 0 24 24" fill="#FFC107" opacity="0.75">
            <path d="M12 2L9.19 8.63L2 9.24L7.46 13.97L5.82 21L12 17.27L18.18 21L16.54 13.97L22 9.24L14.81 8.63L12 2Z"/>
        </svg>
    </div>
    <div class="star" style="bottom: 18%; right: 15%; width: 32px; height: 32px; animation-delay: 1.5s;">
        <svg viewBox="0 0 24 24" fill="#FFD54F" opacity="0.65">
            <path d="M12 2L9.19 8.63L2 9.24L7.46 13.97L5.82 21L12 17.27L18.18 21L16.54 13.97L22 9.24L14.81 8.63L12 2Z"/>
        </svg>
    </div>

    <!-- Main Container -->
    <div class="max-w-md w-full fade-in">
        
        <!-- Logo Header -->
        <div class="text-center mb-6">
            <div class="inline-flex items-center gap-3 glass-card px-6 py-3 rounded-full mb-4">
                <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-md">
                    <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"/>
                    </svg>
                </div>
            </div>
            <h2 class="text-2xl font-bold title-text mb-2">Buat Akun Baru</h2>
            <p class="text-gray-700 font-medium">Bergabung dan mulai petualanganmu!</p>
        </div>

        <!-- Register Card -->
        <div class="glass-card rounded-3xl p-8 relative">
            
            <form method="POST" action="{{ route('register') }}">
                @csrf
                
                @if($errors->any())
                <div class="mb-6 p-4 bg-red-100 border-l-4 border-red-500 rounded-lg">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-red-500 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <div>
                            <p class="font-semibold text-red-800 text-sm">Terjadi Kesalahan!</p>
                            <ul class="list-disc list-inside text-sm text-red-700 mt-1">
                                @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Name Input -->
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-800 mb-2">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                            </svg>
                            Nama Lengkap
                        </span>
                    </label>
                    <input type="text" 
                           name="name" 
                           value="{{ old('name') }}" 
                           required 
                           placeholder="Masukkan nama lengkap"
                           class="form-input w-full px-4 py-3 rounded-xl font-medium text-gray-800">
                </div>

                <!-- Email Input -->
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-800 mb-2">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                            </svg>
                            Email
                        </span>
                    </label>
                    <input type="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           required 
                           placeholder="nama@email.com"
                           class="form-input w-full px-4 py-3 rounded-xl font-medium text-gray-800">
                </div>

                <!-- Password Input -->
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-800 mb-2">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                            </svg>
                            Password
                        </span>
                    </label>
                    <input type="password" 
                           name="password" 
                           required 
                           placeholder="Minimal 8 karakter"
                           class="form-input w-full px-4 py-3 rounded-xl font-medium text-gray-800">
                    <p class="text-xs text-gray-600 mt-1 ml-1">Minimal 8 karakter</p>
                </div>

                <!-- Password Confirmation -->
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-800 mb-2">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Konfirmasi Password
                        </span>
                    </label>
                    <input type="password" 
                           name="password_confirmation" 
                           required 
                           placeholder="Ulangi password"
                           class="form-input w-full px-4 py-3 rounded-xl font-medium text-gray-800">
                </div>

                <!-- Submit Button -->
                <button type="submit" 
                        class="btn-primary w-full text-white font-bold py-3.5 rounded-xl flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6zM16 7a1 1 0 10-2 0v1h-1a1 1 0 100 2h1v1a1 1 0 102 0v-1h1a1 1 0 100-2h-1V7z"/>
                    </svg>
                    Daftar Sekarang
                </button>

                <!-- Login Link -->
                <div class="mt-6 text-center">
                    <p class="text-gray-700 font-medium">
                        Sudah punya akun? 
                        <a href="{{ route('login') }}" class="text-green-600 font-bold hover:underline">Masuk di sini</a>
                    </p>
                </div>
            </form>
        </div>

        <!-- Back to Home -->
        <div class="text-center mt-6">
            <a href="{{ route('welcome') }}" class="inline-flex items-center gap-2 text-gray-700 hover:text-gray-900 font-medium transition">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
                </svg>
                Kembali ke Halaman Utama
            </a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const card = document.querySelector('.glass-card');
            const inputs = document.querySelectorAll('.form-input');
            
            // Card entrance animation
            card.style.transform = 'scale(0.95)';
            card.style.opacity = '0';
            
            setTimeout(() => {
                card.style.transition = 'all 0.5s ease';
                card.style.transform = 'scale(1)';
                card.style.opacity = '1';
            }, 100);

            // Input focus effects
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'translateX(5px)';
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'translateX(0)';
                });
            });

            // Button click animation
            const button = document.querySelector('.btn-primary');
            button.addEventListener('click', function(e) {
                this.style.transform = 'scale(0.98) translateY(-2px)';
                setTimeout(() => {
                    this.style.transform = 'scale(1) translateY(-2px)';
                }, 100);
            });
        });
    </script>

</body>
</html>