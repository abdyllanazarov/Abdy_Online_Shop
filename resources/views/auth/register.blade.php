@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto my-6">

    <div class="glass-modal rounded-3xl p-8 sm:p-10 border border-[#018C52]/25 dark:border-white/20 shadow-2xl relative space-y-6">
        
        <!-- Header -->
        <div class="text-center space-y-2">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-[#018C52] to-[#EB730E] flex items-center justify-center text-2xl mx-auto shadow-lg shadow-[#018C52]/25 border border-white/20 text-white">
                ✨
            </div>
            <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">
                {{ __('Register') }}
            </h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">
                {{ __('Create your account') }}
            </p>
        </div>

        <!-- Registration Form -->
        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Full Name -->
            <div>
                <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
                    {{ __('Full Name') }}
                </label>
                <div class="relative">
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        required 
                        value="{{ old('name') }}" 
                        placeholder="Merdan Amanow" 
                        class="w-full glass-input rounded-2xl pl-11 pr-4 py-3 text-sm font-medium placeholder-slate-400"
                    >
                    <svg class="w-5 h-5 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </div>
            </div>

            <!-- Email Address -->
            <div>
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
                    {{ __('Email address') }}
                </label>
                <div class="relative">
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        required 
                        value="{{ old('email') }}" 
                        placeholder="example@gmail.com" 
                        class="w-full glass-input rounded-2xl pl-11 pr-4 py-3 text-sm font-medium placeholder-slate-400"
                    >
                    <svg class="w-5 h-5 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206"></path></svg>
                </div>
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
                    {{ __('Password') }}
                </label>
                <div class="relative">
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        required 
                        placeholder="••••••••" 
                        class="w-full glass-input rounded-2xl pl-11 pr-4 py-3 text-sm font-medium placeholder-slate-400"
                    >
                    <svg class="w-5 h-5 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
                    {{ __('Confirm Password') }}
                </label>
                <div class="relative">
                    <input 
                        type="password" 
                        id="password_confirmation" 
                        name="password_confirmation" 
                        required 
                        placeholder="••••••••" 
                        class="w-full glass-input rounded-2xl pl-11 pr-4 py-3 text-sm font-medium placeholder-slate-400"
                    >
                    <svg class="w-5 h-5 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full py-3.5 rounded-2xl glass-btn-primary font-black text-sm flex items-center justify-center gap-2 shadow-xl">
                <span>{{ __('Register') }}</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </button>

            <!-- Bottom Link -->
            <div class="text-center pt-2 text-xs text-slate-500 dark:text-slate-400">
                {{ __('Already registered?') }}
                <a href="{{ route('login') }}" class="font-bold text-[#018C52] hover:text-[#EB730E] ml-1 transition-colors">
                    {{ __('Login') }}
                </a>
            </div>

        </form>

    </div>

</div>
@endsection
