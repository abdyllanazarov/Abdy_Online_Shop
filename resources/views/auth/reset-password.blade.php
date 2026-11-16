@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto my-6">

    <div class="glass-modal rounded-3xl p-8 sm:p-10 border border-[#018C52]/25 dark:border-white/20 shadow-2xl relative space-y-6">
        
        <!-- Header -->
        <div class="text-center space-y-2">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-[#018C52] to-[#EB730E] flex items-center justify-center text-2xl mx-auto shadow-lg shadow-[#018C52]/25 border border-white/20 text-white">
                🔒
            </div>
            <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">
                {{ __('Reset Password') }}
            </h1>
            <p class="text-xs text-slate-500 dark:text-slate-300 font-medium">
                {{ __('Enter the 6-digit code sent to your email to log in automatically.') }}
            </p>
        </div>

        <!-- Reset Password Form -->
        <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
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
                        value="{{ old('email', session('reset_email', '')) }}" 
                        placeholder="your-name@gmail.com" 
                        class="w-full glass-input rounded-2xl pl-11 pr-4 py-3 text-sm font-medium placeholder-slate-400"
                    >
                    <svg class="w-5 h-5 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206"></path></svg>
                </div>
            </div>

            <!-- 6-Digit Confirmation Code (Received on Gmail) -->
            <div>
                <label for="code" class="block text-xs font-bold uppercase tracking-wider text-[#018C52] mb-1.5">
                    {{ __('6-Digit Confirmation Code') }}
                </label>
                <input 
                    type="text" 
                    id="code" 
                    name="code" 
                    required 
                    maxlength="6"
                    pattern="[0-9]{6}"
                    inputmode="numeric"
                    placeholder="123456" 
                    class="w-full glass-input rounded-2xl text-center py-4 text-3xl font-black font-mono tracking-[0.5em] border-2 border-[#018C52]/40 focus:border-[#018C52] placeholder:tracking-normal placeholder:text-base placeholder:font-sans"
                    autofocus
                >
                <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1.5 text-center">
                    📧 {{ __('Check your inbox or spam folder for the code.') }}
                </p>
            </div>

            <!-- New Password -->
            <div>
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
                    {{ __('New Password') }}
                    <span class="text-[10px] text-slate-400 normal-case ml-1">({{ __('optional — leave blank to keep existing') }})</span>
                </label>
                <div class="relative">
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="••••••••" 
                        class="w-full glass-input rounded-2xl pl-11 pr-4 py-3 text-sm font-medium placeholder-slate-400"
                    >
                    <svg class="w-5 h-5 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>
            </div>

            <!-- Confirm New Password -->
            <div>
                <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
                    {{ __('Confirm New Password') }}
                </label>
                <div class="relative">
                    <input 
                        type="password" 
                        id="password_confirmation" 
                        name="password_confirmation" 
                        placeholder="••••••••" 
                        class="w-full glass-input rounded-2xl pl-11 pr-4 py-3 text-sm font-medium placeholder-slate-400"
                    >
                    <svg class="w-5 h-5 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full py-3.5 rounded-2xl glass-btn-primary font-black text-sm flex items-center justify-center gap-2 shadow-xl">
                <span>{{ __('Verify Code & Login') }}</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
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
