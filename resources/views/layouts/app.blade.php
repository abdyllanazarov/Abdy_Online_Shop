<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Abdy Market') }} — {{ __('Online Grocery Store') }}</title>

    <!-- Theme Initialization (Runs immediately in head, zero flicker) -->
    <script>
        (function() {
            var theme = localStorage.getItem('theme');
            if (theme === 'dark') {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
                if (!theme) {
                    localStorage.setItem('theme', 'light');
                }
            }
        })();
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Vite Styles and Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
    </style>
</head>
<body class="min-h-screen bg-[#F8FAFC] dark:bg-[#0B0F17] text-[#0F172A] dark:text-[#F8FAFC] relative selection:bg-[#018C52] selection:text-white transition-colors duration-300 overflow-x-clip antialiased">
    
    <!-- Ambient Glassmorphism Mesh Background Blobs (Strictly #018C52 & #EB730E) -->
    <div class="fixed inset-0 pointer-events-none -z-10 overflow-hidden">
        <div class="absolute -top-32 -left-32 w-[34rem] h-[34rem] bg-[#018C52]/5 dark:bg-[#018C52]/20 rounded-full blur-3xl"></div>
        <div class="absolute top-1/4 -right-32 w-[36rem] h-[36rem] bg-[#EB730E]/5 dark:bg-[#EB730E]/15 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 left-1/4 w-[32rem] h-[32rem] bg-[#018C52]/5 dark:bg-[#018C52]/15 rounded-full blur-3xl"></div>
        <div class="absolute top-2/3 right-1/4 w-80 h-80 bg-[#EB730E]/5 dark:bg-[#EB730E]/10 rounded-full blur-3xl"></div>
    </div>

    <!-- Header (Glassmorphic Top Navigation) -->
    <header class="sticky top-0 z-40 backdrop-blur-xl bg-white/95 dark:bg-[#0F172A]/90 border-b border-slate-200 dark:border-white/10 shadow-sm dark:shadow-xl transition-colors">
        <div class="max-w-7xl mx-auto px-2.5 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-14 sm:h-20 gap-1 sm:gap-3">
                
                <!-- Logo (fits cleanly even on narrow 320px phones) -->
                <a href="{{ route('home') }}" class="flex items-center gap-1.5 sm:gap-3 group shrink-0">
                    <div class="w-7 h-7 sm:w-11 sm:h-11 rounded-lg sm:rounded-2xl bg-[#018C52] flex items-center justify-center text-sm sm:text-2xl shadow-md shadow-[#018C52]/30 group-hover:scale-105 transition-transform duration-300 border border-white/40 text-white">
                        🛒
                    </div>
                    <div>
                        <span class="text-[13px] sm:text-xl font-black tracking-tight text-[#0F172A] dark:text-white whitespace-nowrap">
                            Abdy <span class="text-[#EB730E]">Market</span>
                        </span>
                        <span class="hidden sm:block text-xs font-bold text-[#018C52] tracking-wider uppercase">
                            {{ __('Online Grocery Store') }}
                        </span>
                    </div>
                </a>

                <!-- Desktop Navigation Links -->
                <nav class="hidden md:flex items-center gap-2">
                    <a href="{{ route('home') }}" class="px-4 py-2 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('home') ? 'bg-[#018C52]/15 text-[#018C52] dark:bg-white/15 dark:text-white border border-[#018C52]/30 dark:border-white/20' : 'text-slate-600 dark:text-slate-300 hover:text-[#018C52] dark:hover:text-white hover:bg-[#018C52]/10 dark:hover:bg-white/10' }}">
                        {{ __('Catalog') }}
                    </a>
                    @auth
                        <a href="{{ route('orders.index') }}" class="px-4 py-2 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('orders.*') ? 'bg-[#018C52]/15 text-[#018C52] dark:bg-white/15 dark:text-white border border-[#018C52]/30 dark:border-white/20' : 'text-slate-600 dark:text-slate-300 hover:text-[#018C52] dark:hover:text-white hover:bg-[#018C52]/10 dark:hover:bg-white/10' }}">
                            {{ __('My Orders') }}
                        </a>
                    @endauth
                    <!-- Admin Panel Link (Always Visible) -->
                    <a href="{{ route('admin.products.index') }}" class="px-4 py-2 rounded-xl text-sm font-black text-[#EB730E] bg-[#EB730E]/10 border border-[#EB730E]/30 hover:bg-[#EB730E]/20 transition-all flex items-center gap-1.5 shadow-sm">
                        <span>⚡</span>
                        <span>{{ __('Admin Panel') }}</span>
                    </a>
                </nav>

                <!-- Actions: Theme Toggle, Language Switcher, Cart & Auth -->
                <div class="flex items-center gap-1 sm:gap-3 shrink-0">
                    
                    <!-- Light / Dark Mode Toggle Button -->
                    <button 
                        type="button" 
                        onclick="toggleTheme()" 
                        class="p-1.5 sm:p-2.5 rounded-xl sm:rounded-2xl glass-btn border border-[#018C52]/20 dark:border-white/20 text-slate-700 dark:text-slate-200 hover:text-[#018C52] dark:hover:text-white transition-all shadow-sm"
                        title="Toggle Light / Dark Mode"
                    >
                        <!-- Sun Icon (shown in dark mode) -->
                        <svg class="theme-sun-icon w-4 h-4 text-[#EB730E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 9H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                        <!-- Moon Icon (shown in light mode) -->
                        <svg class="theme-moon-icon w-4 h-4 text-[#018C52] hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                        </svg>
                    </button>

                    <!-- Language Switcher (tk, ru, en) with Click-based Toggle -->
                    <div class="relative">
                        @php
                            $currentLocale = app()->getLocale();
                            $locales = [
                                'tk' => ['label' => 'Türkmen', 'flag' => '🇹🇲', 'short' => 'TK'],
                                'ru' => ['label' => 'Русский', 'flag' => '🇷🇺', 'short' => 'RU'],
                                'en' => ['label' => 'English', 'flag' => '🇬🇧', 'short' => 'EN'],
                            ];
                        @endphp
                        <button 
                            type="button" 
                            id="langDropdownBtn" 
                            class="flex items-center gap-1 sm:gap-1.5 px-1.5 sm:px-3 py-1.5 sm:py-2 rounded-xl sm:rounded-2xl text-[11px] sm:text-xs font-bold glass-btn border border-[#018C52]/20 dark:border-white/20 text-slate-700 dark:text-slate-200"
                        >
                            <span>{{ $locales[$currentLocale]['flag'] ?? '🌐' }}</span>
                            <span>{{ $locales[$currentLocale]['short'] ?? strtoupper($currentLocale) }}</span>
                            <svg class="hidden sm:block w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>

                        <div 
                            id="langDropdownMenu" 
                            class="hidden absolute right-0 mt-2 w-36 glass-modal rounded-2xl py-1.5 shadow-2xl border border-[#018C52]/20 dark:border-white/20 z-50 animate-fade-in"
                        >
                            @foreach($locales as $code => $data)
                                <a 
                                    href="{{ route('language.switch', $code) }}" 
                                    class="flex items-center gap-2.5 px-3.5 py-2 text-xs font-bold {{ $currentLocale === $code ? 'text-[#018C52] bg-[#018C52]/10' : 'text-slate-700 dark:text-slate-300 hover:text-[#018C52] dark:hover:text-white hover:bg-slate-100 dark:hover:bg-white/10' }} transition-colors"
                                >
                                    <span>{{ $data['flag'] }}</span>
                                    <span>{{ $data['label'] }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Cart Button with Counter Badge -->
                    @php
                        $cartItemsCount = array_sum(array_column(session('cart', []), 'quantity'));
                    @endphp
                    <a href="{{ route('cart.index') }}" class="relative flex items-center gap-1 sm:gap-2 px-2 sm:px-4 py-1.5 sm:py-2.5 rounded-xl sm:rounded-2xl glass-btn-primary font-bold text-xs sm:text-sm shadow-md group">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                        <span class="hidden sm:inline">{{ __('Cart') }}</span>
                        <span class="cart-badge-count {{ $cartItemsCount > 0 ? '' : 'hidden' }} inline-flex items-center justify-center min-w-[18px] sm:min-w-[20px] h-[18px] sm:h-5 px-1 sm:px-1.5 text-[10px] sm:text-xs font-black text-white bg-[#EB730E] rounded-full shadow-md transition-transform duration-300">
                            {{ $cartItemsCount }}
                        </span>
                    </a>

                    <!-- Auth Dropdown / Buttons (Desktop) -->
                    @auth
                        <div class="relative group hidden sm:block">
                            <button type="button" class="flex items-center gap-2 px-3 py-2 rounded-2xl glass-btn border border-[#018C52]/20 dark:border-white/20 text-xs font-bold text-slate-700 dark:text-slate-200">
                                <div class="w-6 h-6 rounded-full bg-[#018C52] text-white font-bold flex items-center justify-center text-[10px]">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <span class="max-w-[90px] truncate">{{ Auth::user()->name }}</span>
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <div class="absolute right-0 mt-2 w-48 glass-modal rounded-2xl py-2 shadow-2xl border border-[#018C52]/20 dark:border-white/20 hidden group-hover:block transition-all z-50">
                                <div class="px-4 py-2 border-b border-slate-200 dark:border-white/10">
                                    <div class="text-xs font-bold text-slate-900 dark:text-white truncate">{{ Auth::user()->name }}</div>
                                    <div class="text-[11px] text-slate-500 dark:text-slate-400 truncate">{{ Auth::user()->email }}</div>
                                </div>
                                <a href="{{ route('orders.index') }}" class="block px-4 py-2 text-xs text-slate-700 dark:text-slate-300 hover:text-[#018C52] dark:hover:text-white hover:bg-slate-100 dark:hover:bg-white/10 font-medium">
                                    📦 {{ __('My Orders') }}
                                </a>
                                <a href="{{ route('admin.products.index') }}" class="block px-4 py-2 text-xs text-[#EB730E] hover:bg-slate-100 dark:hover:bg-white/10 font-bold">
                                    ⚡ {{ __('Admin Panel') }}
                                </a>
                                <form action="{{ route('logout') }}" method="POST" class="pt-1 mt-1 border-t border-slate-200 dark:border-white/10">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-xs text-[#EB730E] hover:bg-slate-100 dark:hover:bg-white/10 font-bold">
                                        🚪 {{ __('Logout') }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="hidden sm:flex items-center gap-1.5 sm:gap-2">
                            <a href="{{ route('login') }}" class="px-3 py-2 rounded-xl text-xs font-bold glass-btn border border-[#018C52]/20 dark:border-white/20 text-slate-700 dark:text-slate-200 hover:text-[#018C52] dark:hover:text-white">
                                {{ __('Login') }}
                            </a>
                            <a href="{{ route('register') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold bg-[#018C52] hover:bg-[#016e40] text-white transition-all shadow-md">
                                {{ __('Register') }}
                            </a>
                        </div>
                    @endauth

                    <!-- Mobile Hamburger Button -->
                    <button 
                        type="button" 
                        onclick="toggleMobileMenu()" 
                        class="md:hidden p-1.5 rounded-xl glass-btn border border-[#018C52]/20 dark:border-white/20 text-slate-700 dark:text-slate-200"
                        title="Open Menu"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>

                </div>
            </div>
        </div>

        <!-- Mobile Top Quick Bar (Fits 100% edge-to-edge on any phone width) -->
        <div class="md:hidden border-t border-slate-200/80 dark:border-white/10">
            <div class="grid grid-cols-4 gap-1 px-2 py-1.5">
                <a href="{{ route('home') }}" class="px-1 py-1.5 rounded-xl text-[10.5px] font-bold text-center truncate border {{ request()->routeIs('home') ? 'bg-[#018C52] text-white border-[#018C52]' : 'glass-btn border-[#018C52]/20 text-slate-700 dark:text-slate-200' }}">
                    🛒 {{ __('Catalog') }}
                </a>
                <a href="{{ route('cart.index') }}" class="px-1 py-1.5 rounded-xl text-[10.5px] font-bold text-center truncate border flex items-center justify-center gap-1 {{ request()->routeIs('cart.*') ? 'bg-[#018C52] text-white border-[#018C52]' : 'glass-btn border-[#018C52]/20 text-slate-700 dark:text-slate-200' }}">
                    <span class="truncate">🛍️ {{ __('Cart') }}</span>
                    <span class="cart-badge-count {{ $cartItemsCount > 0 ? '' : 'hidden' }} shrink-0 px-1 py-0 rounded-full text-[9px] font-black bg-[#EB730E] text-white">{{ $cartItemsCount }}</span>
                </a>
                @auth
                    <a href="{{ route('orders.index') }}" class="px-1 py-1.5 rounded-xl text-[10.5px] font-bold text-center truncate border {{ request()->routeIs('orders.*') ? 'bg-[#018C52] text-white border-[#018C52]' : 'glass-btn border-[#018C52]/20 text-slate-700 dark:text-slate-200' }}">
                        📦 {{ __('My Orders') }}
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="px-1 py-1.5 rounded-xl text-[10.5px] font-black text-center truncate border border-[#EB730E]/40 bg-[#EB730E]/10 text-[#EB730E]">
                        ⚡ {{ __('Admin') }}
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-1 py-1.5 rounded-xl text-[10.5px] font-bold text-center truncate border {{ request()->routeIs('login') ? 'bg-[#018C52] text-white border-[#018C52]' : 'glass-btn border-[#018C52]/20 text-slate-700 dark:text-slate-200' }}">
                        🔐 {{ __('Login') }}
                    </a>
                    <a href="{{ route('register') }}" class="px-1 py-1.5 rounded-xl text-[10.5px] font-black text-center truncate border border-[#018C52] bg-[#018C52] text-white">
                        ✨ {{ __('Register') }}
                    </a>
                @endauth
            </div>
        </div>

        <!-- Mobile Drawer / Dropdown Menu -->
        <div id="mobileMenu" class="hidden md:hidden max-h-[75vh] overflow-y-auto border-t border-[#018C52]/20 dark:border-white/10 bg-white/95 dark:bg-[#0F172A]/95 backdrop-blur-2xl px-4 py-4 space-y-2 animate-fade-in shadow-2xl">
            <a href="{{ route('home') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-2xl text-sm font-bold text-slate-800 dark:text-white hover:bg-[#018C52]/10 hover:text-[#018C52] transition-colors">
                <span>🛒</span>
                <span>{{ __('Catalog') }}</span>
            </a>
            <a href="{{ route('cart.index') }}" class="flex items-center justify-between px-4 py-2.5 rounded-2xl text-sm font-bold text-slate-800 dark:text-white hover:bg-[#018C52]/10 hover:text-[#018C52] transition-colors">
                <span class="flex items-center gap-3">
                    <span>🛍️</span>
                    <span>{{ __('Cart') }}</span>
                </span>
                <span class="px-2 py-0.5 rounded-full text-xs font-black text-white bg-[#EB730E]">
                    {{ $cartItemsCount }}
                </span>
            </a>
            <a href="{{ route('orders.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-2xl text-sm font-bold text-slate-800 dark:text-white hover:bg-[#018C52]/10 hover:text-[#018C52] transition-colors">
                <span>📦</span>
                <span>{{ __('My Orders') }}</span>
            </a>
            <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-2xl text-sm font-black text-[#EB730E] bg-[#EB730E]/10 border border-[#EB730E]/30 transition-colors">
                <span>⚡</span>
                <span>{{ __('Admin Panel') }}</span>
            </a>

            <div class="pt-2 border-t border-slate-200 dark:border-white/10">
                @auth
                    <div class="px-4 py-2 mb-2 text-xs text-slate-500 dark:text-slate-400">
                        {{ __('User') }}: <strong class="text-slate-900 dark:text-white">{{ Auth::user()->name }}</strong>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-2xl text-sm font-bold text-[#EB730E] hover:bg-[#EB730E]/10 transition-colors">
                            <span>🚪</span>
                            <span>{{ __('Logout') }}</span>
                        </button>
                    </form>
                @else
                    <div class="grid grid-cols-2 gap-2 pt-1">
                        <a href="{{ route('login') }}" class="py-2.5 text-center rounded-2xl text-xs font-bold glass-btn border border-[#018C52]/20 text-slate-800 dark:text-white">
                            {{ __('Login') }}
                        </a>
                        <a href="{{ route('register') }}" class="py-2.5 text-center rounded-2xl text-xs font-bold bg-[#018C52] text-white">
                            {{ __('Register') }}
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    <!-- Global Alert / Flash Messages -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 min-h-[calc(100vh-16rem)] pb-32 md:pb-12">
        @if (session('success'))
            <div class="mb-6 p-4 rounded-2xl glass-panel bg-[#018C52]/10 border-[#018C52]/30 text-[#018C52] flex items-center justify-between shadow-lg">
                <div class="flex items-center gap-3">
                    <span class="text-xl">✨</span>
                    <span class="text-sm font-bold">{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-[#018C52] hover:opacity-75 text-lg font-bold">&times;</button>
            </div>
        @endif

        @if (session('status'))
            <div class="mb-6 p-4 rounded-2xl glass-panel bg-[#018C52]/10 border-[#018C52]/30 text-[#018C52] flex items-center justify-between shadow-lg">
                <div class="flex items-center gap-3">
                    <span class="text-xl">📬</span>
                    <span class="text-sm font-bold">{{ session('status') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-[#018C52] hover:opacity-75 text-lg font-bold">&times;</button>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-2xl glass-panel bg-[#EB730E]/10 border-[#EB730E]/30 text-[#EB730E] shadow-lg">
                <div class="flex items-start gap-3">
                    <span class="text-xl">⚠️</span>
                    <ul class="text-sm font-semibold list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Mobile Phone Bottom App Navigation Bar (5 even columns — fits 100% on any phone width) -->
    <nav class="md:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 dark:bg-[#0B0F17]/95 border-t border-[#018C52]/20 dark:border-white/10 backdrop-blur-2xl shadow-2xl">
        <div class="grid grid-cols-5 items-center gap-0.5 px-1.5 py-1.5">
            <!-- Catalog -->
            <a href="{{ route('home') }}" class="flex flex-col items-center justify-center gap-0.5 py-1 px-0.5 rounded-xl text-[9.5px] font-bold {{ request()->routeIs('home') ? 'bg-[#018C52]/10 text-[#018C52]' : 'text-slate-600 dark:text-slate-300' }}">
                <span class="text-base leading-none">🛒</span>
                <span class="truncate w-full text-center">{{ __('Catalog') }}</span>
            </a>

            <!-- Cart -->
            <a href="{{ route('cart.index') }}" class="relative flex flex-col items-center justify-center gap-0.5 py-1 px-0.5 rounded-xl text-[9.5px] font-bold {{ request()->routeIs('cart.*') ? 'bg-[#018C52]/10 text-[#018C52]' : 'text-slate-600 dark:text-slate-300' }}">
                <div class="relative leading-none">
                    <span class="text-base">🛍️</span>
                    <span class="cart-badge-count {{ $cartItemsCount > 0 ? '' : 'hidden' }} absolute -top-1.5 -right-2.5 min-w-[15px] h-[15px] px-1 rounded-full text-[8.5px] font-black text-white bg-[#EB730E] flex items-center justify-center">
                        {{ $cartItemsCount }}
                    </span>
                </div>
                <span class="truncate w-full text-center">{{ __('Cart') }}</span>
            </a>

            @auth
                <!-- My Orders -->
                <a href="{{ route('orders.index') }}" class="flex flex-col items-center justify-center gap-0.5 py-1 px-0.5 rounded-xl text-[9.5px] font-bold {{ request()->routeIs('orders.*') ? 'bg-[#018C52]/10 text-[#018C52]' : 'text-slate-600 dark:text-slate-300' }}">
                    <span class="text-base leading-none">📦</span>
                    <span class="truncate w-full text-center">{{ __('My Orders') }}</span>
                </a>

                <!-- Admin Panel -->
                <a href="{{ route('admin.products.index') }}" class="flex flex-col items-center justify-center gap-0.5 py-1 px-0.5 rounded-xl text-[9.5px] font-black {{ request()->routeIs('admin.*') ? 'bg-[#EB730E]/15 text-[#EB730E]' : 'text-[#EB730E]' }}">
                    <span class="text-base leading-none">⚡</span>
                    <span class="truncate w-full text-center">{{ __('Admin') }}</span>
                </a>

                <!-- Logout -->
                <form action="{{ route('logout') }}" method="POST" class="w-full">
                    @csrf
                    <button type="submit" class="w-full flex flex-col items-center justify-center gap-0.5 py-1 px-0.5 rounded-xl text-[9.5px] font-bold text-[#EB730E]">
                        <span class="text-base leading-none">🚪</span>
                        <span class="truncate w-full text-center">{{ __('Logout') }}</span>
                    </button>
                </form>
            @else
                <!-- Login -->
                <a href="{{ route('login') }}" class="flex flex-col items-center justify-center gap-0.5 py-1 px-0.5 rounded-xl text-[9.5px] font-bold {{ request()->routeIs('login') ? 'bg-[#018C52]/10 text-[#018C52]' : 'text-slate-600 dark:text-slate-300' }}">
                    <span class="text-base leading-none">🔐</span>
                    <span class="truncate w-full text-center">{{ __('Login') }}</span>
                </a>

                <!-- Register -->
                <a href="{{ route('register') }}" class="flex flex-col items-center justify-center gap-0.5 py-1 px-0.5 rounded-xl text-[9.5px] font-black {{ request()->routeIs('register') ? 'bg-[#018C52] text-white' : 'bg-[#018C52]/10 text-[#018C52]' }}">
                    <span class="text-base leading-none">✨</span>
                    <span class="truncate w-full text-center">{{ __('Register') }}</span>
                </a>

                <!-- Admin Panel -->
                <a href="{{ route('admin.products.index') }}" class="flex flex-col items-center justify-center gap-0.5 py-1 px-0.5 rounded-xl text-[9.5px] font-black {{ request()->routeIs('admin.*') ? 'bg-[#EB730E]/15 text-[#EB730E]' : 'text-[#EB730E]' }}">
                    <span class="text-base leading-none">⚡</span>
                    <span class="truncate w-full text-center">{{ __('Admin') }}</span>
                </a>
            @endauth
        </div>
    </nav>

    <!-- Footer in Glassmorphism style -->
    <footer class="backdrop-blur-xl bg-white/90 dark:bg-[#0B0F17]/95 border-t border-[#018C52]/20 dark:border-white/10 mt-16 py-12 transition-colors pb-24 md:pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-10">
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-[#018C52] flex items-center justify-center text-xl text-white">
                            🛒
                        </div>
                        <span class="text-lg font-black text-slate-900 dark:text-white tracking-tight">Abdy Market</span>
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed font-medium">
                        {{ __('Premium quality groceries, fruits, vegetables and daily essentials with fast contactless delivery.') }}
                    </p>
                </div>

                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-[#018C52] mb-3">{{ __('Fast Delivery') }}</h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">{{ __('Within 45 minutes across the city') }}</p>
                    <p class="text-xs font-bold text-[#EB730E] mt-2">📞 +993 (12) 45-67-89</p>
                </div>

                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-[#018C52] mb-3">{{ __('Eco Organic') }}</h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">{{ __('100% farm fresh natural products') }}</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-2">📍 Aşgabat ş., Türkmenistan</p>
                </div>

                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-[#018C52] mb-3">{{ __('Secure Payment') }}</h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">{{ __('Cash or card on delivery') }}</p>
                    <div class="mt-3 flex items-center gap-2 text-2xl">
                        <span>💵</span>
                        <span>💳</span>
                        <span>🛡️</span>
                    </div>
                </div>
            </div>

            <div class="pt-8 border-t border-slate-200 dark:border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
                <div>
                    © {{ date('Y') }} Abdy Market. {{ __('Online Grocery Store') }}.
                </div>
                <div class="flex items-center gap-4 text-slate-500 dark:text-slate-400 font-semibold">
                    <span class="text-[#018C52]">Glassmorphism</span>
                    <span>•</span>
                    <span class="text-[#EB730E]">XAMPP MySQL</span>
                    <span>•</span>
                    <a href="{{ route('admin.products.index') }}" class="text-[#EB730E] hover:underline font-bold">⚡ Admin Panel</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Toast Container -->
    <div id="toast-container" class="fixed bottom-20 md:bottom-6 right-6 z-50 flex flex-col gap-3 pointer-events-none"></div>

    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            if (menu) {
                menu.classList.toggle('hidden');
            }
        }
    </script>

    @stack('scripts')
</body>
</html>
