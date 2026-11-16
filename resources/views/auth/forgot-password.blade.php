@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto my-6">

    <div class="glass-modal rounded-3xl p-8 sm:p-10 border border-[#018C52]/25 dark:border-white/20 shadow-2xl relative space-y-6">
        
        <!-- Header -->
        <div class="text-center space-y-2">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-[#018C52] to-[#EB730E] flex items-center justify-center text-2xl mx-auto shadow-lg shadow-[#018C52]/25 border border-white/20 text-white">
                🔑
            </div>
            <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">
                {{ __('Forgot Password') }}
            </h1>
            <p class="text-xs text-slate-500 dark:text-slate-300 leading-relaxed font-medium">
                {{ __("Enter your email address and we'll send a 6-digit confirmation code to reset your password.") }}
            </p>
        </div>

        <!-- Info Banner -->
        <div class="p-3.5 rounded-2xl bg-[#018C52]/10 border border-[#018C52]/25 text-xs text-[#018C52] leading-relaxed font-medium">
            📬 <strong>{{ __('How it works') }}:</strong>
            {{ __('Enter your email → receive a 6-digit code → enter the code on the next page → you are logged in automatically!') }}
        </div>

        <!-- Form to send code -->
        <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
            @csrf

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
                        placeholder="your-name@gmail.com" 
                        class="w-full glass-input rounded-2xl pl-11 pr-4 py-3 text-sm font-medium placeholder-slate-400"
                        autofocus
                    >
                    <svg class="w-5 h-5 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206"></path></svg>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full py-3.5 rounded-2xl glass-btn-primary font-black text-sm flex items-center justify-center gap-2 shadow-xl">
                <span>{{ __('Send Reset Code') }}</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </button>

            <!-- Bottom Link -->
            <div class="text-center pt-2 text-xs text-slate-500 dark:text-slate-400">
                <a href="{{ route('login') }}" class="font-bold text-slate-600 dark:text-slate-300 hover:text-[#018C52] dark:hover:text-white inline-flex items-center gap-1">
                    ← {{ __('Back to Login') }}
                </a>
            </div>

        </form>

    </div>

</div>
@endsection
