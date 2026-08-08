<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BurnoutShield — AI-Powered Burnout Risk Prediction System</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        primary: {
                            50: '#f0f4ff', 100: '#e0e9ff', 200: '#c7d4f5',
                            300: '#a5b8ed', 400: '#6b82d6', 500: '#4f63d2',
                            600: '#3d50c3', 700: '#2f3fa8', 800: '#1e2d7a', 900: '#141e54'
                        },
                        accent: {
                            50: '#fff7ed', 100: '#ffedd5', 200: '#fed7aa',
                            400: '#fb923c', 500: '#f97316', 600: '#ea580c',
                        },
                        burnout: {
                            low: '#10b981', moderate: '#f59e0b', high: '#ef4444', severe: '#dc2626'
                        },
                        surface: { DEFAULT: '#ffffff', dark: '#0F172A', card: '#ffffff', 'card-dark': '#1E293B' }
                    },
                    animation: {
                        'fade-up': 'fadeUp 0.6s ease-out forwards',
                        'fade-in': 'fadeIn 0.8s ease-out forwards',
                        'fade-in-delay': 'fadeIn 0.8s ease-out 0.2s forwards',
                        'fade-in-delay-2': 'fadeIn 0.8s ease-out 0.4s forwards',
                        'fade-in-delay-3': 'fadeIn 0.8s ease-out 0.6s forwards',
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-soft': 'pulseSoft 3s ease-in-out infinite',
                        'slide-down': 'slideDown 0.4s ease-out forwards',
                    },
                    keyframes: {
                        fadeUp: { '0%': { opacity: '0', transform: 'translateY(30px)' }, '100%': { opacity: '1', transform: 'translateY(0)' } },
                        fadeIn: { '0%': { opacity: '0' }, '100%': { opacity: '1' } },
                        float: { '0%, 100%': { transform: 'translateY(0px)' }, '50%': { transform: 'translateY(-20px)' } },
                        pulseSoft: { '0%, 100%': { opacity: '0.6' }, '50%': { opacity: '1' } },
                        slideDown: { '0%': { opacity: '0', maxHeight: '0' }, '100%': { opacity: '1', maxHeight: '400px' } },
                    }
                }
            }
        }
    </script>

    <style>
        body { font-family: 'Inter', sans-serif; overflow-x: hidden; }
        html { scroll-behavior: smooth; }
        .opacity-0 { opacity: 0; }

        .card-hover { transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .card-hover:hover { transform: translateY(-6px); box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04); }
        .dark .card-hover:hover { box-shadow: 0 20px 25px -5px rgba(0,0,0,0.3); }

        .btn-primary { transition: all 0.3s ease; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(79, 99, 210, 0.3); }
        .btn-outline { transition: all 0.3s ease; }
        .btn-outline:hover { transform: translateY(-2px); }
        .nav-link { position: relative; cursor: pointer; }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: #4f63d2;
            transition: width 0.3s ease;
        }
        .nav-link:hover::after { width: 100%; }
        .dark .nav-link::after { background: #a5b8ed; }

        .mobile-menu { transition: max-height 0.4s ease, opacity 0.3s ease; overflow: hidden; }
        .mobile-menu.open { max-height: 500px; opacity: 1; }
        .mobile-menu.closed { max-height: 0; opacity: 0; }

        /* Progress bar animations */
        .progress-fill { transition: width 1.5s ease-out; }

        /* Dark mode overrides for landing */
        .dark .text-slate-800 { color: #e2e8f0; }
        .dark .text-slate-900 { color: #f1f5f9; }
        .dark .text-slate-700 { color: #cbd5e1; }
        .dark .text-slate-600 { color: #94a3b8; }
        .dark .text-slate-500 { color: #64748b; }
        .dark .bg-white { background-color: #1E293B; }
        .dark .bg-slate-50 { background-color: #0F172A; }
        .dark .border-slate-100 { border-color: #334155; }
        .dark .border-slate-200 { border-color: #334155; }
        .dark .bg-primary-50 { background-color: rgba(79, 99, 210, 0.15); }
        .dark .bg-accent-50 { background-color: rgba(249, 115, 22, 0.15); }
        .dark .bg-emerald-50 { background-color: rgba(16, 185, 129, 0.15); }
        .dark .bg-purple-50 { background-color: rgba(168, 85, 247, 0.15); }

        /* Timeline connector */
        .timeline-line { position: absolute; top: 40px; left: 50%; transform: translateX(-50%); width: 2px; height: calc(100% - 40px); }
        @media (min-width: 768px) {
            .timeline-line { top: 50%; left: auto; width: calc(100% - 4rem); height: 2px; right: 2rem; transform: none; }
        }

        /* Glass morphism */
        .glass { background: rgba(255,255,255,0.7); backdrop-filter: blur(20px); }
        .dark .glass { background: rgba(15,23,42,0.8); backdrop-filter: blur(20px); }
    </style>
</head>
<body class="bg-white text-slate-800 antialiased">

    <!-- ============================================================ -->
    <!-- NAVBAR                                                       -->
    <!-- ============================================================ -->
    <nav class="fixed top-0 left-0 right-0 z-50 glass border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-18">
                <a href="#" class="flex items-center gap-2.5">
                    <span class="text-2xl">🔥</span>
                    <div>
                        <span class="text-base sm:text-lg font-bold text-slate-800">BurnoutShield</span>
                        <span class="hidden sm:block text-xs text-primary-500 font-medium -mt-0.5">AI-Powered Wellness</span>
                    </div>
                </a>

                <div class="hidden md:flex items-center gap-6">
                    <a href="#fenomena" class="nav-link text-sm font-medium text-slate-600 hover:text-primary-600 transition-colors">{{ __('Phenomenon') }}</a>
                    <a href="#tingkat" class="nav-link text-sm font-medium text-slate-600 hover:text-primary-600 transition-colors">{{ __('Risk Levels') }}</a>
                    <a href="#fitur" class="nav-link text-sm font-medium text-slate-600 hover:text-primary-600 transition-colors">{{ __('Features') }}</a>
                    <a href="#contact" class="nav-link text-sm font-medium text-slate-600 hover:text-primary-600 transition-colors">{{ __('Contact') }}</a>
                    <x-language-switcher />
                    <a href="{{ route('login') }}" class="btn-primary inline-flex items-center gap-2 px-5 py-2.5 bg-primary-500 text-white rounded-lg text-sm font-semibold hover:bg-primary-600 transition-all shadow-lg shadow-primary-500/25">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                        {{ __('Login') }}
                    </a>
                </div>

                <button id="menuBtnLP" onclick="toggleMenuLP()" class="md:hidden p-2 text-slate-600 hover:text-primary-600 focus:outline-none">
                    <svg id="menuIconLP" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg id="closeIconLP" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <div id="mobileMenuLP" class="md:hidden closed mobile-menu border-t border-slate-100 bg-white/95 backdrop-blur-md">
            <div class="px-4 py-4 space-y-3">
                <a href="#fenomena" onclick="closeMenuLP()" class="block px-4 py-2.5 text-sm font-medium text-slate-600 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition-colors">{{ __('Phenomenon') }}</a>
                <a href="#tingkat" onclick="closeMenuLP()" class="block px-4 py-2.5 text-sm font-medium text-slate-600 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition-colors">{{ __('Risk Levels') }}</a>
                <a href="#fitur" onclick="closeMenuLP()" class="block px-4 py-2.5 text-sm font-medium text-slate-600 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition-colors">{{ __('Features') }}</a>
                <a href="#contact" onclick="closeMenuLP()" class="block px-4 py-2.5 text-sm font-medium text-slate-600 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition-colors">{{ __('Contact') }}</a>
                <div class="px-4 py-2">
                    <x-language-switcher />
                </div>
                <a href="{{ route('login') }}" onclick="closeMenuLP()" class="block w-full text-center px-4 py-2.5 bg-primary-500 text-white rounded-lg text-sm font-semibold hover:bg-primary-600 transition-colors">{{ __('Login') }}</a>
            </div>
        </div>
    </nav>

    <!-- ============================================================ -->
    <!-- HERO                                                         -->
    <!-- ============================================================ -->
    <section class="relative min-h-screen flex items-center pt-24 pb-16 sm:pt-28 sm:pb-20 overflow-hidden">
        <!-- Background decorations -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-40 -left-20 w-80 h-80 bg-primary-100 rounded-full opacity-40 blur-3xl"></div>
            <div class="absolute bottom-40 -right-20 w-96 h-96 bg-accent-100 rounded-full opacity-30 blur-3xl"></div>
            <div class="absolute top-1/2 left-1/3 w-[500px] h-[500px] bg-primary-50 rounded-full opacity-20 blur-3xl"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                <!-- Left: Text -->
                <div class="text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-primary-50 border border-primary-100 rounded-full text-primary-600 text-xs font-semibold mb-6 opacity-0 animate-fade-in">
                        <span class="w-2 h-2 bg-accent-500 rounded-full animate-pulse-soft"></span>
                        {{ __('ML-Based Burnout Prediction System') }}
                    </div>
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-slate-900 leading-tight mb-4 opacity-0 animate-fade-up">
                        Burnout<span class="text-primary-500">Shield</span>
                    </h1>
                    <p class="text-base sm:text-lg text-primary-600 font-semibold mb-4 opacity-0 animate-fade-in-delay">
                        AI-Powered Burnout Risk Prediction System
                    </p>
                    <p class="text-sm sm:text-base text-slate-500 leading-relaxed max-w-xl mx-auto lg:mx-0 mb-8 opacity-0 animate-fade-in-delay-2">
                        {{ __('BurnoutShield is a Machine Learning-based burnout risk prediction system that helps users detect burnout risk early, based on') }} <strong class="text-slate-700">{{ __('33 assessment variables') }}</strong> {{ __('covering demographic, work, lifestyle, and psychological indicator data.') }}
                    </p>
                    <div class="flex flex-col sm:flex-row gap-3 justify-center lg:justify-start opacity-0 animate-fade-in-delay-3">
                        <a href="{{ route('login') }}" class="btn-primary inline-flex items-center justify-center gap-2 px-8 py-3 bg-primary-500 text-white rounded-xl text-sm font-semibold hover:bg-primary-600 transition-all shadow-lg shadow-primary-500/30">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                            {{ __('Get Started Now') }}
                        </a>
                        <a href="#fenomena" class="btn-outline inline-flex items-center justify-center gap-2 px-8 py-3 border-2 border-slate-200 text-slate-700 rounded-xl text-sm font-semibold hover:border-primary-200 hover:text-primary-600 hover:bg-primary-50 transition-all">
                            {{ __('Learn More') }}
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                        </a>
                    </div>

                    <!-- Stats row -->
                    <div class="flex items-center gap-6 sm:gap-10 mt-10 justify-center lg:justify-start opacity-0 animate-fade-in-delay-3">
                        <div class="text-center">
                            <div class="text-2xl sm:text-3xl font-bold text-primary-500">33</div>
                            <div class="text-xs text-slate-500 mt-0.5">{{ __('Assessment Variables') }}</div>
                        </div>
                        <div class="w-px h-10 bg-slate-200"></div>
                        <div class="text-center">
                            <div class="text-2xl sm:text-3xl font-bold text-accent-500">4</div>
                            <div class="text-xs text-slate-500 mt-0.5">{{ __('Risk Levels') }}</div>
                        </div>
                        <div class="w-px h-10 bg-slate-200"></div>
                        <div class="text-center">
                            <div class="text-2xl sm:text-3xl font-bold text-emerald-500">ML</div>
                            <div class="text-xs text-slate-500 mt-0.5">Logistic Regression</div>
                        </div>
                    </div>
                </div>

                <!-- Right: Ilustrasi Kesehatan Mental -->
                <div class="hidden lg:flex justify-center items-center opacity-0 animate-fade-in-delay-2">
                    <div class="relative w-full max-w-lg">
                        <!-- Floating elements -->
                        <div class="absolute -top-4 -right-4 w-20 h-20 bg-accent-100 rounded-2xl rotate-12 flex items-center justify-center shadow-lg animate-float">
                            <svg class="w-10 h-10 text-accent-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div class="absolute -bottom-6 -left-6 w-24 h-24 bg-primary-100 rounded-full flex items-center justify-center shadow-lg animate-float" style="animation-delay: 2s;">
                            <svg class="w-12 h-12 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>

                        <!-- Main illustration card - Dashboard Preview -->
                        <div class="bg-white rounded-3xl shadow-2xl p-6 border border-slate-100">
                            <!-- Header mockup -->
                            <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
                                <div class="flex items-center gap-2">
                                    <span class="text-lg">🔥</span>
                                    <span class="text-sm font-bold text-slate-800">BurnoutShield</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="w-2 h-2 rounded-full bg-emerald-400"></div>
                                    <span class="text-xs text-slate-500">Live</span>
                                </div>
                            </div>

                            <!-- Risk indicator -->
                            <div class="mb-5">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-xs font-semibold text-slate-600">Risk Level</span>
                                    <span class="text-xs font-bold text-accent-500 bg-accent-50 px-2 py-0.5 rounded-full">Moderate</span>
                                </div>
                                <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full w-3/5 bg-gradient-to-r from-emerald-400 via-yellow-400 to-red-500 rounded-full"></div>
                                </div>
                            </div>

                            <!-- Mini chart bars -->
                            <div class="grid grid-cols-5 gap-1.5 mb-5">
                                @for($i = 0; $i < 5; $i++)
                                <div class="h-16 rounded-lg bg-slate-100 relative overflow-hidden">
                                    @php
                                        $heights = ['40%', '65%', '85%', '45%', '70%'];
                                        $colors = ['bg-emerald-400', 'bg-yellow-400', 'bg-red-400', 'bg-emerald-400', 'bg-accent-400'];
                                    @endphp
                                    <div class="absolute bottom-0 w-full {{ $colors[$i] }} rounded-t-lg" style="height: {{ $heights[$i] }};"></div>
                                </div>
                                @endfor
                            </div>

                            <!-- Stats row -->
                            <div class="grid grid-cols-3 gap-3">
                                <div class="bg-primary-50 rounded-xl p-3 text-center">
                                    <div class="text-sm font-bold text-primary-600">PHQ-9</div>
                                    <div class="text-xs text-slate-500 mt-0.5">Depression</div>
                                </div>
                                <div class="bg-accent-50 rounded-xl p-3 text-center">
                                    <div class="text-sm font-bold text-accent-600">GAD-7</div>
                                    <div class="text-xs text-slate-500 mt-0.5">Anxiety</div>
                                </div>
                                <div class="bg-emerald-50 rounded-xl p-3 text-center">
                                    <div class="text-sm font-bold text-emerald-600">Stress</div>
                                    <div class="text-xs text-slate-500 mt-0.5">Score</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================ -->
    <!-- FENOMENA BURNOUT                                             -->
    <!-- ============================================================ -->
    <section id="fenomena" class="py-16 sm:py-20 lg:py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-12 sm:mb-16">
                <span class="inline-block px-4 py-1.5 bg-red-50 border border-red-100 rounded-full text-red-600 text-xs font-semibold mb-4">{{ __('Phenomenon') }}</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 mb-4">{{ __('Why') }} <span class="text-primary-500">Burnout</span> {{ __('Should Not Be Ignored?') }}</h2>
                <p class="text-sm sm:text-base text-slate-500 leading-relaxed">
                    {{ __('Burnout has become a global health crisis. WHO classifies burnout as an occupational phenomenon affecting millions of workers worldwide.') }}
                </p>
            </div>

            <!-- Infographic Flow -->
            <div class="relative max-w-4xl mx-auto">
                <!-- Desktop horizontal connector -->
                <div class="hidden sm:block absolute top-1/2 left-0 right-0 h-0.5 bg-gradient-to-r from-emerald-400 via-yellow-400 via-orange-400 to-red-500 -translate-y-1/2 rounded-full"></div>

                <div class="grid grid-cols-1 sm:grid-cols-5 gap-4 sm:gap-6">
                    <!-- Step 1 -->
                    <div class="card-hover bg-white rounded-2xl p-5 sm:p-6 text-center border border-slate-100 relative z-10">
                        <div class="w-14 h-14 mx-auto bg-emerald-50 rounded-full flex items-center justify-center mb-3">
                            <svg class="w-7 h-7 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h4 class="text-sm font-bold text-slate-800 mb-1">{{ __('Burnout Onset') }}</h4>
                        <p class="text-xs text-slate-500">{{ __('Physical & mental exhaustion') }}</p>
                        <div class="sm:hidden mt-2 text-slate-400">
                            <svg class="w-4 h-4 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7"/></svg>
                        </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="card-hover bg-white rounded-2xl p-5 sm:p-6 text-center border border-slate-100 relative z-10 sm:mt-8">
                        <div class="w-14 h-14 mx-auto bg-yellow-50 rounded-full flex items-center justify-center mb-3">
                            <svg class="w-7 h-7 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h4 class="text-sm font-bold text-slate-800 mb-1">{{ __('Chronic Stress') }}</h4>
                        <p class="text-xs text-slate-500">{{ __('Constant work pressure') }}</p>
                        <div class="sm:hidden mt-2 text-slate-400">
                            <svg class="w-4 h-4 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7"/></svg>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="card-hover bg-white rounded-2xl p-5 sm:p-6 text-center border border-slate-100 relative z-10">
                        <div class="w-14 h-14 mx-auto bg-orange-50 rounded-full flex items-center justify-center mb-3">
                            <svg class="w-7 h-7 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                        </div>
                        <h4 class="text-sm font-bold text-slate-800 mb-1">{{ __('Declining Productivity') }}</h4>
                        <p class="text-xs text-slate-500">{{ __('Performance & motivation drop') }}</p>
                        <div class="sm:hidden mt-2 text-slate-400">
                            <svg class="w-4 h-4 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7"/></svg>
                        </div>
                    </div>

                    <!-- Step 4 -->
                    <div class="card-hover bg-white rounded-2xl p-5 sm:p-6 text-center border border-slate-100 relative z-10 sm:mt-8">
                        <div class="w-14 h-14 mx-auto bg-red-50 rounded-full flex items-center justify-center mb-3">
                            <svg class="w-7 h-7 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18.364 5.636a9 9 0 010 12.728m-2.829-2.829a5 5 0 000-7.07m-4.243 4.243a1 1 0 010-1.414"/></svg>
                        </div>
                        <h4 class="text-sm font-bold text-slate-800 mb-1">{{ __('Mental Health Issues') }}</h4>
                        <p class="text-xs text-slate-500">{{ __('Anxiety & depression') }}</p>
                        <div class="sm:hidden mt-2 text-slate-400">
                            <svg class="w-4 h-4 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7"/></svg>
                        </div>
                    </div>

                    <!-- Step 5 -->
                    <div class="card-hover bg-white rounded-2xl p-5 sm:p-6 text-center border border-slate-100 relative z-10">
                        <div class="w-14 h-14 mx-auto bg-purple-50 rounded-full flex items-center justify-center mb-3">
                            <svg class="w-7 h-7 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h4 class="text-sm font-bold text-slate-800 mb-1">{{ __('Depression Risk') }}</h4>
                        <p class="text-xs text-slate-500">{{ __('Drastic decline in quality of life') }}</p>
                    </div>
                </div>

                <!-- Arrow indicators (mobile) -->
                <div class="sm:hidden flex justify-center mt-6">
                    <div class="text-xs text-slate-400 italic">{{ __('The longer it goes unaddressed, the worse the impact') }}</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================ -->
    <!-- 4 TINGKAT RISIKO BURNOUT                                     -->
    <!-- ============================================================ -->
    <section id="tingkat" class="py-16 sm:py-20 lg:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-12 sm:mb-16">
                <span class="inline-block px-4 py-1.5 bg-primary-50 border border-primary-100 rounded-full text-primary-600 text-xs font-semibold mb-4">{{ __('Classification') }}</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 mb-4">4 {{ __('Burnout') }} <span class="text-primary-500">{{ __('Risk Tiers') }}</span></h2>
                <p class="text-sm sm:text-base text-slate-500 leading-relaxed">
                    {{ __('Based on research findings, burnout risk is classified into 4 levels using a Logistic Regression model.') }}
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6">
                <!-- Level 1: Low -->
                <div class="card-hover bg-white rounded-2xl p-6 border border-emerald-100 shadow-sm relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-emerald-50 rounded-bl-full"></div>
                    <div class="relative">
                        <div class="text-4xl mb-3">😊</div>
                        <span class="inline-block px-3 py-0.5 bg-emerald-50 text-emerald-600 text-xs font-bold rounded-full mb-2">Level 1</span>
                        <h3 class="text-lg font-bold text-emerald-600 mb-2">Low</h3>
                        <p class="text-xs text-slate-500 leading-relaxed mb-4">{{ __('Shows no significant burnout symptoms. Mental and physical condition remains good.') }}</p>
                        <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full w-1/4 bg-emerald-400 rounded-full progress-fill"></div>
                        </div>
                        <div class="text-xs text-slate-400 mt-1">{{ __('Low Risk') }}</div>
                    </div>
                </div>

                <!-- Level 2: Moderate -->
                <div class="card-hover bg-white rounded-2xl p-6 border border-yellow-100 shadow-sm relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-yellow-50 rounded-bl-full"></div>
                    <div class="relative">
                        <div class="text-4xl mb-3">🙂</div>
                        <span class="inline-block px-3 py-0.5 bg-yellow-50 text-yellow-600 text-xs font-bold rounded-full mb-2">Level 2</span>
                        <h3 class="text-lg font-bold text-yellow-600 mb-2">Moderate</h3>
                        <p class="text-xs text-slate-500 leading-relaxed mb-4">{{ __('Beginning to show early burnout symptoms. Requires attention and better stress management.') }}</p>
                        <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full w-2/4 bg-yellow-400 rounded-full progress-fill"></div>
                        </div>
                        <div class="text-xs text-slate-400 mt-1">{{ __('Moderate Risk') }}</div>
                    </div>
                </div>

                <!-- Level 3: High -->
                <div class="card-hover bg-white rounded-2xl p-6 border border-orange-100 shadow-sm relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-orange-50 rounded-bl-full"></div>
                    <div class="relative">
                        <div class="text-4xl mb-3">😟</div>
                        <span class="inline-block px-3 py-0.5 bg-orange-50 text-orange-600 text-xs font-bold rounded-full mb-2">Level 3</span>
                        <h3 class="text-lg font-bold text-orange-600 mb-2">High</h3>
                        <p class="text-xs text-slate-500 leading-relaxed mb-4">{{ __('Burnout symptoms are fairly severe. Prompt intervention and counseling are strongly recommended.') }}</p>
                        <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full w-3/4 bg-orange-400 rounded-full progress-fill"></div>
                        </div>
                        <div class="text-xs text-slate-400 mt-1">{{ __('High Risk') }}</div>
                    </div>
                </div>

                <!-- Level 4: Severe -->
                <div class="card-hover bg-white rounded-2xl p-6 border border-red-100 shadow-sm relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-red-50 rounded-bl-full"></div>
                    <div class="relative">
                        <div class="text-4xl mb-3">😫</div>
                        <span class="inline-block px-3 py-0.5 bg-red-50 text-red-600 text-xs font-bold rounded-full mb-2">Level 4</span>
                        <h3 class="text-lg font-bold text-red-600 mb-2">Severe</h3>
                        <p class="text-xs text-slate-500 leading-relaxed mb-4">{{ __('Burnout condition is very severe and requires immediate professional care from a psychologist or psychiatrist.') }}</p>
                        <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full w-full bg-red-500 rounded-full progress-fill"></div>
                        </div>
                        <div class="text-xs text-slate-400 mt-1">{{ __('Very High Risk') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================ -->
    <!-- FITUR SISTEM                                                 -->
    <!-- ============================================================ -->
    <section id="fitur" class="py-16 sm:py-20 lg:py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-12 sm:mb-16">
                <span class="inline-block px-4 py-1.5 bg-accent-50 border border-accent-100 rounded-full text-accent-600 text-xs font-semibold mb-4">{{ __('Features') }}</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 mb-4">{{ __('Key Features of') }} <span class="text-primary-500">BurnoutShield</span></h2>
                <p class="text-sm sm:text-base text-slate-500 leading-relaxed">
                    {{ __('A comprehensive burnout prediction system combining Machine Learning, AI, and calendar integration.') }}
                </p>
            </div>

            <!-- Row 1: 3 cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
                <!-- Fitur 1: Dashboard Analytics -->
                <div class="card-hover group bg-white rounded-2xl p-6 border border-slate-100 shadow-sm hover:border-primary-200 h-full">
                    <div class="flex flex-col">
                        <div class="w-14 h-14 mb-4 bg-primary-50 rounded-xl flex items-center justify-center group-hover:bg-primary-100 transition-colors">
                            <svg class="w-7 h-7 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/></svg>
                        </div>
                        <h3 class="text-base font-bold text-slate-800 mb-2">Dashboard Analytics</h3>
                        <p class="text-sm text-slate-500 leading-relaxed">{{ __('Real-time visualization of burnout prediction results and user statistics. Track burnout risk trends with interactive charts and comprehensive reports.') }}</p>
                    </div>
                </div>

                <!-- Fitur 2: 33 Assessment Variables -->
                <div class="card-hover group bg-white rounded-2xl p-6 border border-slate-100 shadow-sm hover:border-primary-200 h-full">
                    <div class="flex flex-col">
                        <div class="w-14 h-14 mb-4 bg-accent-50 rounded-xl flex items-center justify-center group-hover:bg-accent-100 transition-colors">
                            <svg class="w-7 h-7 text-accent-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <h3 class="text-base font-bold text-slate-800 mb-2">33 Assessment Variables</h3>
                        <p class="text-sm text-slate-500 leading-relaxed">{{ __('The assessment consists of 33 variables covering demographic, work, and lifestyle data, along with psychological indicators (PHQ-9, GAD-7, Stress Score).') }}</p>
                    </div>
                </div>

                <!-- Fitur 3: Machine Learning -->
                <div class="card-hover group bg-white rounded-2xl p-6 border border-slate-100 shadow-sm hover:border-primary-200 h-full">
                    <div class="flex flex-col">
                        <div class="w-14 h-14 mb-4 bg-purple-50 rounded-xl flex items-center justify-center group-hover:bg-purple-100 transition-colors">
                            <svg class="w-7 h-7 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <h3 class="text-base font-bold text-slate-800 mb-2">Machine Learning</h3>
                        <p class="text-sm text-slate-500 leading-relaxed">{{ __('Predicts burnout risk using a Logistic Regression algorithm trained on tech-industry datasets.') }}</p>
                    </div>
                </div>
            </div>

            <!-- Row 2: 2 centered cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 max-w-2xl mx-auto mt-5 sm:mt-6 gap-5 sm:gap-6">
                <!-- Fitur 4: Gemini AI Recommendation -->
                <div class="card-hover group bg-white rounded-2xl p-6 border border-slate-100 shadow-sm hover:border-primary-200 h-full">
                    <div class="flex flex-col">
                        <div class="w-14 h-14 mb-4 bg-emerald-50 rounded-xl flex items-center justify-center group-hover:bg-emerald-100 transition-colors">
                            <svg class="w-7 h-7 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.455 2.456L21.75 6l-1.036.259a3.375 3.375 0 00-2.455 2.456zM16.894 20.567L16.5 21.75l-.394-1.183a2.25 2.25 0 00-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 001.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 001.423 1.423l1.183.394-1.183.394a2.25 2.25 0 00-1.423 1.423z"/></svg>
                        </div>
                        <h3 class="text-base font-bold text-slate-800 mb-2">Gemini AI Recommendation</h3>
                        <p class="text-sm text-slate-500 leading-relaxed">{{ __('Provides personalized AI-based recommendations from Google Gemini, based on burnout prediction results for each user.') }}</p>
                    </div>
                </div>

                <!-- Fitur 5: Google Calendar Integration -->
                <div class="card-hover group bg-white rounded-2xl p-6 border border-slate-100 shadow-sm hover:border-primary-200 h-full">
                    <div class="flex flex-col">
                        <div class="w-14 h-14 mb-4 bg-blue-50 rounded-xl flex items-center justify-center group-hover:bg-blue-100 transition-colors">
                            <svg class="w-7 h-7 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                        </div>
                        <h3 class="text-base font-bold text-slate-800 mb-2">Google Calendar Integration</h3>
                        <p class="text-sm text-slate-500 leading-relaxed">{{ __('AI recommendations can be synced to Google Calendar as daily routine reminders to support mental health and work-life balance.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================ -->
    <!-- ALUR PENGGUNAAN                                              -->
    <!-- ============================================================ -->
    <section class="py-16 sm:py-20 lg:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-12 sm:mb-16">
                <span class="inline-block px-4 py-1.5 bg-primary-50 border border-primary-100 rounded-full text-primary-600 text-xs font-semibold mb-4">{{ __('Guide') }}</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 mb-4">{{ __('How to Use') }} <span class="text-primary-500">BurnoutShield</span></h2>
                <p class="text-sm sm:text-base text-slate-500 leading-relaxed">
                    {{ __('Follow these simple steps to start early detection of burnout risk.') }}
                </p>
            </div>

            <div class="relative max-w-5xl mx-auto">
                <!-- Timeline connector bar -->
                <div class="hidden md:block absolute top-1/2 left-8 right-8 h-1 bg-gradient-to-r from-primary-200 via-accent-200 to-emerald-200 rounded-full -translate-y-1/2"></div>

                <div class="grid grid-cols-1 md:grid-cols-6 gap-4 sm:gap-5">
                    @php
                        $steps = [
                            ['num' => '1', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>', 'title' => __('Login'), 'desc' => __('Create an account & sign in'), 'color' => 'bg-primary-500'],
                            ['num' => '2', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>', 'title' => __('Complete Profile'), 'desc' => __('Demographic & work data'), 'color' => 'bg-primary-400'],
                            ['num' => '3', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>', 'title' => '33 Assessment', 'desc' => __('Fill out the full questionnaire'), 'color' => 'bg-accent-500'],
                            ['num' => '4', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>', 'title' => __('Burnout Prediction'), 'desc' => __('4-level risk result'), 'color' => 'bg-accent-400'],
                            ['num' => '5', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/>', 'title' => 'AI Recommendation', 'desc' => __('Personalized recommendations'), 'color' => 'bg-emerald-500'],
                            ['num' => '6', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>', 'title' => 'Sync Calendar', 'desc' => __('Daily routine schedule'), 'color' => 'bg-emerald-400'],
                        ];
                    @endphp

                    @foreach($steps as $idx => $step)
                    <div class="text-center relative">
                        <!-- Mobile arrow -->
                        @if($idx < count($steps) - 1)
                        <div class="md:hidden flex justify-center my-2">
                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                        </div>
                        @endif

                        <div class="card-hover bg-white rounded-2xl p-4 sm:p-5 border border-slate-100 shadow-sm relative z-10 h-full flex flex-col items-center">
                            <div class="w-12 h-12 {{ $step['color'] }} rounded-xl flex items-center justify-center text-white font-bold text-sm mb-3 shadow-lg">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $step['icon'] !!}</svg>
                            </div>
                            <span class="text-xs font-bold text-slate-400 mb-1">{{ __('Step') }} {{ $step['num'] }}</span>
                            <h4 class="text-sm font-bold text-slate-800 mb-1">{{ $step['title'] }}</h4>
                            <p class="text-xs text-slate-500">{{ $step['desc'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================ -->
    <!-- DASHBOARD PREVIEW MOCKUP                                     -->
    <!-- ============================================================ -->
    <section class="py-16 sm:py-20 lg:py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-12 sm:mb-16">
                <span class="inline-block px-4 py-1.5 bg-emerald-50 border border-emerald-100 rounded-full text-emerald-600 text-xs font-semibold mb-4">{{ __('Preview') }}</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 mb-4">{{ __('Dashboard Preview') }}</h2>
                <p class="text-sm sm:text-base text-slate-500 leading-relaxed">
                    {{ __('An intuitive interface to monitor and manage mental wellbeing.') }}
                </p>
            </div>

            <!-- Mockup Dashboard -->
            <div class="max-w-5xl mx-auto">
                <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 overflow-hidden">
                    <!-- Mockup Top Bar -->
                    <div class="flex items-center justify-between px-5 sm:px-6 py-3 sm:py-4 border-b border-slate-100">
                        <div class="flex items-center gap-3">
                            <span class="text-lg">🔥</span>
                            <span class="text-sm font-bold text-slate-800 hidden sm:block">BurnoutShield Dashboard</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="flex items-center gap-1.5 px-3 py-1.5 bg-slate-100 rounded-lg">
                                <div class="w-2 h-2 rounded-full bg-emerald-400"></div>
                                <span class="text-xs text-slate-500">Online</span>
                            </div>
                            <div class="w-7 h-7 rounded-full bg-primary-500 flex items-center justify-center text-white text-xs font-bold">U</div>
                        </div>
                    </div>

                    <!-- Mockup Content -->
                    <div class="flex flex-col md:flex-row">
                        <!-- Sidebar Mockup -->
                        <div class="w-full md:w-48 bg-slate-50 p-4 border-b md:border-b-0 md:border-r border-slate-100">
                            <div class="space-y-2">
                                @foreach([
                                    ['Dashboard', 'M4 6h16M4 12h16M4 18h16', true],
                                    ['Assessment', 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', false],
                                    ['History', 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', false],
                                    ['Calendar', 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', false],
                                ] as $item)
                                <div class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ $item[2] ? 'bg-primary-500 text-white' : 'text-slate-500 hover:bg-slate-100' }} transition-colors cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item[1] }}"/></svg>
                                    <span class="text-xs font-medium">{{ $item[0] }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Main Panel Mockup -->
                        <div class="flex-1 p-4 sm:p-6">
                            <!-- Stats Cards -->
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-5">
                                @foreach([
                                    ['Risk Level', 'Moderate', 'text-accent-500', 'bg-accent-50'],
                                    ['PHQ-9', '12', 'text-primary-500', 'bg-primary-50'],
                                    ['GAD-7', '8', 'text-primary-500', 'bg-primary-50'],
                                    ['Stress', '65', 'text-accent-500', 'bg-accent-50'],
                                ] as $stat)
                                <div class="bg-slate-50 rounded-xl p-3 text-center">
                                    <div class="text-xs text-slate-500 mb-0.5">{{ $stat[0] }}</div>
                                    <div class="text-lg font-bold {{ $stat[2] }}">{{ $stat[1] }}</div>
                                </div>
                                @endforeach
                            </div>

                            <!-- Chart Area -->
                            <div class="bg-slate-50 rounded-xl p-4 sm:p-5 mb-4">
                                <div class="flex items-center justify-between mb-4">
                                    <span class="text-xs font-semibold text-slate-600">Risk Trend</span>
                                    <span class="text-xs text-slate-400">Last 6 assessments</span>
                                </div>
                                <div class="flex items-end gap-2 sm:gap-3 h-24 sm:h-32">
                                    @foreach([
                                        ['h' => '30%', 'c' => 'bg-emerald-400'],
                                        ['h' => '45%', 'c' => 'bg-emerald-400'],
                                        ['h' => '55%', 'c' => 'bg-yellow-400'],
                                        ['h' => '70%', 'c' => 'bg-yellow-400'],
                                        ['h' => '60%', 'c' => 'bg-accent-400'],
                                        ['h' => '65%', 'c' => 'bg-accent-400'],
                                    ] as $bar)
                                    <div class="flex-1 flex flex-col items-center gap-1">
                                        <div class="w-full rounded-t-md {{ $bar['c'] }}" style="height: {{ $bar['h'] }};"></div>
                                        <div class="w-full h-1 bg-slate-200 rounded"></div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Bottom row -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div class="bg-slate-50 rounded-xl p-3 sm:p-4">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="text-xs font-semibold text-slate-600">AI Recommendation</span>
                                        <span class="text-xs font-medium text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">Gemini AI</span>
                                    </div>
                                    <p class="text-xs text-slate-500 italic">"{{ __('Try a 10-minute mindfulness exercise before starting work...') }}"</p>
                                </div>
                                <div class="bg-slate-50 rounded-xl p-3 sm:p-4">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="text-xs font-semibold text-slate-600">Next Session</span>
                                        <span class="text-xs text-slate-400">Calendar</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <div class="w-2 h-2 rounded-full bg-primary-400"></div>
                                        <span class="text-xs text-slate-500">Mindfulness Exercise — {{ __('Today') }} 14:00</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================ -->
    <!-- CONTACT                                                      -->
    <!-- ============================================================ -->
    <section id="contact" class="py-16 sm:py-20 lg:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-12 sm:mb-16">
                <span class="inline-block px-4 py-1.5 bg-primary-50 border border-primary-100 rounded-full text-primary-600 text-xs font-semibold mb-4">Contact</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 mb-4">{{ __('Contact') }} <span class="text-primary-500">{{ __('Us') }}</span></h2>
                <p class="text-sm sm:text-base text-slate-500 leading-relaxed">
                    {{ __('If you have any questions, suggestions, or need help, feel free to reach out to us.') }}
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 max-w-4xl mx-auto">
                <a href="https://wa.me/6281219276962" target="_blank" rel="noopener noreferrer" class="card-hover bg-white rounded-2xl p-6 sm:p-8 text-center border border-slate-100 shadow-sm group">
                    <div class="w-16 h-16 mx-auto bg-emerald-50 rounded-full flex items-center justify-center mb-4 group-hover:bg-emerald-100 transition-colors">
                        <svg class="w-8 h-8 text-emerald-500" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    </div>
                    <h4 class="text-base font-bold text-slate-800 mb-1">WhatsApp</h4>
                    <p class="text-sm text-slate-500">081219276962</p>
                </a>

                <a href="mailto:riyanmaulana0506@gmail.com" class="card-hover bg-white rounded-2xl p-6 sm:p-8 text-center border border-slate-100 shadow-sm group">
                    <div class="w-16 h-16 mx-auto bg-primary-50 rounded-full flex items-center justify-center mb-4 group-hover:bg-primary-100 transition-colors">
                        <svg class="w-8 h-8 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <h4 class="text-base font-bold text-slate-800 mb-1">Email</h4>
                    <p class="text-sm text-slate-500">riyanmaulana0506@gmail.com</p>
                </a>

                <a href="https://instagram.com/rxyanz05" target="_blank" rel="noopener noreferrer" class="card-hover bg-white rounded-2xl p-6 sm:p-8 text-center border border-slate-100 shadow-sm group">
                    <div class="w-16 h-16 mx-auto bg-accent-50 rounded-full flex items-center justify-center mb-4 group-hover:bg-accent-100 transition-colors">
                        <svg class="w-8 h-8 text-accent-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0zM12 9a3 3 0 100 6 3 3 0 000-6z"/></svg>
                    </div>
                    <h4 class="text-base font-bold text-slate-800 mb-1">Instagram</h4>
                    <p class="text-sm text-slate-500">@rxyanz05</p>
                </a>
            </div>
        </div>
    </section>

    <!-- ============================================================ -->
    <!-- FOOTER                                                       -->
    <!-- ============================================================ -->
    <footer class="bg-slate-900 text-slate-400 py-10 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col items-center text-center">
                <div class="flex items-center gap-2.5 mb-3">
                    <span class="text-2xl">🔥</span>
                    <span class="text-base font-bold text-white">BurnoutShield</span>
                </div>
                <p class="text-sm text-slate-500 mb-1">AI-Powered Burnout Risk Prediction System</p>
                <p class="text-xs text-slate-600">&copy; 2026 BurnoutShield</p>
                <p class="text-xs text-slate-600 mt-1">Universitas Gunadarma</p>
            </div>
        </div>
    </footer>

    <!-- ============================================================ -->
    <!-- JAVASCRIPT                                                   -->
    <!-- ============================================================ -->
    <script>
        // Mobile menu
        function toggleMenuLP() {
            const menu = document.getElementById('mobileMenuLP');
            const menuIcon = document.getElementById('menuIconLP');
            const closeIcon = document.getElementById('closeIconLP');

            if (menu.classList.contains('closed')) {
                menu.classList.remove('closed');
                menu.classList.add('open');
                menuIcon.classList.add('hidden');
                closeIcon.classList.remove('hidden');
            } else {
                menu.classList.remove('open');
                menu.classList.add('closed');
                menuIcon.classList.remove('hidden');
                closeIcon.classList.add('hidden');
            }
        }

        function closeMenuLP() {
            const menu = document.getElementById('mobileMenuLP');
            const menuIcon = document.getElementById('menuIconLP');
            const closeIcon = document.getElementById('closeIconLP');
            menu.classList.remove('open');
            menu.classList.add('closed');
            menuIcon.classList.remove('hidden');
            closeIcon.classList.add('hidden');
        }

        window.addEventListener('resize', function() {
            if (window.innerWidth >= 768) closeMenuLP();
        });

        // Intersection Observer for scroll animations
        document.addEventListener('DOMContentLoaded', function() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate-fade-up');
                        entry.target.style.opacity = '1';
                    }
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('.animate-on-scroll').forEach(el => {
                el.style.opacity = '0';
                observer.observe(el);
            });
        });
    </script>
</body>
</html>

