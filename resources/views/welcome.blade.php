<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuizMaster - Asah Otakmu!</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
        }

        /* Improved Gradient Background - Better Contrast */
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

        /* Glassmorphism Card with Better Contrast */
        .glass-card {
            background: rgba(255, 255, 255, 0.35);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.3);
        }

        .glass-header {
            background: rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }

        /* Floating Animation for Mascot */
        .animate-float {
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-12px); }
        }

        /* Star Animations */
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

        /* Button Styles with Better Contrast */
        .btn-login {
            background: linear-gradient(135deg, #42A5F5 0%, #1E88E5 100%);
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(30, 136, 229, 0.3);
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(30, 136, 229, 0.5);
        }

        .btn-register {
            background: linear-gradient(135deg, #66BB6A 0%, #43A047 100%);
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(67, 160, 71, 0.3);
        }

        .btn-register:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(67, 160, 71, 0.5);
        }

        /* Question Box with Better Contrast */
        .question-box {
            background: rgba(255, 255, 255, 0.92);
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        }

        /* Fade In Animation */
        .fade-in {
            animation: fadeIn 0.8s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Pulse Animation for Logo */
        .pulse-slow {
            animation: pulse 3s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.03); }
        }

        /* Better Text Contrast */
        .title-text {
            color: #2C3E50;
            text-shadow: 2px 2px 4px rgba(255, 255, 255, 0.5);
        }
    </style>
</head>
<body class="gradient-bg min-h-screen flex items-center justify-center p-4 relative">
    
    <!-- Floating Stars Decoration - Reduced Size -->
    <div class="star star-float" style="top: 12%; left: 12%; width: 32px; height: 32px; animation-delay: 0s;">
        <svg viewBox="0 0 24 24" fill="#FFD700" opacity="0.7">
            <path d="M12 2L9.19 8.63L2 9.24L7.46 13.97L5.82 21L12 17.27L18.18 21L16.54 13.97L22 9.24L14.81 8.63L12 2Z"/>
        </svg>
    </div>
    <div class="star star-float" style="top: 68%; left: 8%; width: 26px; height: 26px; animation-delay: 1s;">
        <svg viewBox="0 0 24 24" fill="#FFC107" opacity="0.75">
            <path d="M12 2L9.19 8.63L2 9.24L7.46 13.97L5.82 21L12 17.27L18.18 21L16.54 13.97L22 9.24L14.81 8.63L12 2Z"/>
        </svg>
    </div>
    <div class="star" style="top: 22%; right: 10%; width: 28px; height: 28px; animation-delay: 0.5s;">
        <svg viewBox="0 0 24 24" fill="#FFEB3B" opacity="0.8">
            <path d="M12 2L9.19 8.63L2 9.24L7.46 13.97L5.82 21L12 17.27L18.18 21L16.54 13.97L22 9.24L14.81 8.63L12 2Z"/>
        </svg>
    </div>
    <div class="star star-float" style="top: 58%; right: 12%; width: 34px; height: 34px; animation-delay: 1.5s;">
        <svg viewBox="0 0 24 24" fill="#FFD54F" opacity="0.65">
            <path d="M12 2L9.19 8.63L2 9.24L7.46 13.97L5.82 21L12 17.27L18.18 21L16.54 13.97L22 9.24L14.81 8.63L12 2Z"/>
        </svg>
    </div>

    <!-- Main Container - Reduced Max Width -->
    <div class="glass-card rounded-3xl max-w-3xl w-full p-0 fade-in relative">
        
        <!-- Header with Logo - Reduced Padding -->
        <div class="glass-header px-5 py-3 flex items-center justify-between">
            <div class="flex items-center gap-2 pulse-slow">
                <div class="w-9 h-9 bg-white rounded-full flex items-center justify-center shadow-md">
                    <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"/>
                    </svg>
                </div>
                <span class="text-lg font-bold text-gray-800">QUIZMASTER</span>
            </div>
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                </svg>
            </div>
        </div>

        <!-- Content Area - Reduced Padding -->
        <div class="p-6 md:p-8 text-center relative">
            
            <!-- Mascot Illustration - Reduced Size -->
            <div class="mb-5 animate-float">
                <div class="w-36 h-36 mx-auto bg-white rounded-full flex items-center justify-center shadow-lg border-4 border-white">
                    <!-- Owl Mascot SVG - Scaled Down -->
                    <svg viewBox="0 0 200 200" class="w-32 h-32">
                        <ellipse cx="100" cy="120" rx="60" ry="70" fill="#D4A574"/>
                        <ellipse cx="50" cy="120" rx="25" ry="45" fill="#C89968" transform="rotate(-20 50 120)"/>
                        <ellipse cx="150" cy="120" rx="25" ry="45" fill="#C89968" transform="rotate(20 150 120)"/>
                        <circle cx="100" cy="70" r="45" fill="#D4A574"/>
                        <ellipse cx="75" cy="35" rx="12" ry="25" fill="#D4A574"/>
                        <ellipse cx="125" cy="35" rx="12" ry="25" fill="#D4A574"/>
                        <circle cx="85" cy="70" r="20" fill="white"/>
                        <circle cx="115" cy="70" r="20" fill="white"/>
                        <circle cx="85" cy="70" r="12" fill="#333"/>
                        <circle cx="115" cy="70" r="12" fill="#333"/>
                        <circle cx="82" cy="65" r="4" fill="white"/>
                        <circle cx="112" cy="65" r="4" fill="white"/>
                        <circle cx="85" cy="70" r="22" fill="none" stroke="#1E88E5" stroke-width="3"/>
                        <circle cx="115" cy="70" r="22" fill="none" stroke="#1E88E5" stroke-width="3"/>
                        <line x1="107" y1="70" x2="93" y2="70" stroke="#1E88E5" stroke-width="3"/>
                        <line x1="63" y1="70" x2="50" y2="65" stroke="#1E88E5" stroke-width="3"/>
                        <line x1="137" y1="70" x2="150" y2="65" stroke="#1E88E5" stroke-width="3"/>
                        <polygon points="100,80 95,90 105,90" fill="#F4A460"/>
                        <ellipse cx="100" cy="130" rx="35" ry="40" fill="#E8C9A0"/>
                        <rect x="70" y="140" width="60" height="40" rx="5" fill="#42A5F5" stroke="#1E88E5" stroke-width="2"/>
                        <rect x="75" y="145" width="50" height="30" fill="#E3F2FD"/>
                        <line x1="80" y1="150" x2="115" y2="150" stroke="#90CAF9" stroke-width="2"/>
                        <line x1="80" y1="157" x2="115" y2="157" stroke="#90CAF9" stroke-width="2"/>
                        <line x1="80" y1="164" x2="105" y2="164" stroke="#90CAF9" stroke-width="2"/>
                        <ellipse cx="85" cy="190" rx="15" ry="8" fill="#F4A460"/>
                        <ellipse cx="115" cy="190" rx="15" ry="8" fill="#F4A460"/>
                    </svg>
                </div>
                
                <!-- Thought Bubble - Reduced Size -->
                <div class="absolute top-0 right-8 md:right-16">
                    <div class="relative">
                        <div class="bg-white rounded-full w-10 h-10 flex items-center justify-center shadow-lg border-2 border-gray-200">
                            <span class="text-xl font-bold text-gray-700">?</span>
                        </div>
                        <div class="absolute -bottom-1 -left-1 bg-white rounded-full w-3 h-3 shadow border border-gray-200"></div>
                        <div class="absolute -bottom-3 -left-3 bg-white rounded-full w-2 h-2 shadow border border-gray-200"></div>
                    </div>
                </div>
            </div>

            <!-- Main Title - Reduced Size -->
            <h1 class="text-3xl md:text-4xl font-black title-text mb-6 tracking-tight leading-tight">
                ASAH OTAKMU! TAKLUKKAN KUIS SERU!
            </h1>

            <!-- Question Box - Reduced Padding -->
            <div class="question-box max-w-xl mx-auto p-6 relative">
                <!-- Star Decorations - Reduced Size -->
                <div class="absolute -top-3 -left-3 star-float" style="animation-delay: 0.3s;">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="#FFD700" opacity="0.85">
                        <path d="M12 2L9.19 8.63L2 9.24L7.46 13.97L5.82 21L12 17.27L18.18 21L16.54 13.97L22 9.24L14.81 8.63L12 2Z"/>
                    </svg>
                </div>
                <div class="absolute -bottom-3 -right-3 star-float" style="animation-delay: 0.7s;">
                    <svg width="30" height="30" viewBox="0 0 24 24" fill="#FFC107" opacity="0.8">
                        <path d="M12 2L9.19 8.63L2 9.24L7.46 13.97L5.82 21L12 17.27L18.18 21L16.54 13.97L22 9.24L14.81 8.63L12 2Z"/>
                    </svg>
                </div>

                <p class="text-base md:text-lg text-gray-800 font-semibold mb-5">
                    Apikah sudah memiliki akun?
                </p>

                <!-- Action Buttons - Reduced Size -->
                <div class="flex flex-col md:flex-row gap-3 justify-center items-center">
                    
                    <!-- Login Button -->
                    <a href="{{ route('login') }}" class="btn-login w-full md:w-auto px-6 py-3 rounded-full text-white font-bold text-base flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                        </svg>
                        PASTI! AYO, MASUK!
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </a>

                    <!-- Register Button -->
                    <a href="{{ route('register') }}" class="btn-register w-full md:w-auto px-6 py-3 rounded-full text-white font-bold text-base flex items-center justify-center gap-2">
                        BELUM? DAFTAR SEKARANG
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                        </svg>
                    </a>

                </div>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const card = document.querySelector('.glass-card');
            card.style.transform = 'scale(0.95)';
            card.style.opacity = '0';
            
            setTimeout(() => {
                card.style.transition = 'all 0.5s ease';
                card.style.transform = 'scale(1)';
                card.style.opacity = '1';
            }, 100);

            const buttons = document.querySelectorAll('a[href]');
            buttons.forEach(button => {
                button.addEventListener('click', function(e) {
                    this.style.transform = 'scale(0.96) translateY(-3px)';
                    setTimeout(() => {
                        this.style.transform = 'scale(1) translateY(-3px)';
                    }, 100);
                });
            });
        });
    </script>

</body>
</html>