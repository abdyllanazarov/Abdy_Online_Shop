@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto my-6">

    <div class="glass-modal rounded-3xl p-8 sm:p-10 border border-[#018C52]/25 dark:border-white/20 shadow-2xl relative space-y-6">
        
        <!-- Header -->
        <div class="text-center space-y-2">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-[#018C52] to-[#EB730E] flex items-center justify-center text-2xl mx-auto shadow-lg shadow-[#018C52]/25 border border-white/20 text-white">
                🔐
            </div>
            <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">
                {{ __('Login') }}
            </h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">
                {{ __('Sign in to your account') }}
            </p>
        </div>

        <!-- Login Form -->
        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Email -->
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
                        placeholder="user@gmail.com" 
                        class="w-full glass-input rounded-2xl pl-11 pr-4 py-3 text-sm font-medium placeholder-slate-400"
                    >
                    <svg class="w-5 h-5 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206"></path></svg>
                </div>
            </div>

            <!-- Password -->
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300">
                        {{ __('Password') }}
                    </label>
                    <a href="{{ route('password.request') }}" class="text-xs font-bold text-[#018C52] hover:text-[#EB730E] transition-colors">
                        {{ __('Forgot password?') }}
                    </a>
                </div>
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

            <!-- Remember Me -->
            <div class="flex items-center">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded text-[#018C52] focus:ring-[#018C52] bg-white/10 border-slate-300 dark:border-white/20">
                    <span class="text-xs text-slate-600 dark:text-slate-300 font-medium">{{ __('Remember me') }}</span>
                </label>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full py-3.5 rounded-2xl glass-btn-primary font-black text-sm flex items-center justify-center gap-2 shadow-xl">
                <span>{{ __('Login') }}</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </button>

            <!-- Demo Credentials Hint -->
            <div class="p-3.5 rounded-2xl bg-[#018C52]/10 border border-[#018C52]/20 text-[11px] text-slate-600 dark:text-slate-300 leading-relaxed font-medium">
                💡 <strong class="text-slate-800 dark:text-white">{{ __('Demo users') }}:</strong><br>
                {{ __('User') }}: <code class="text-[#018C52] font-bold">user@gmail.com</code> / <code class="text-[#018C52] font-bold">password</code><br>
                {{ __('Admin Panel') }}: <code class="text-[#EB730E] font-bold">admin@abdy-shop.com</code> / <code class="text-[#EB730E] font-bold">password</code>
            </div>

            <!-- Bottom Link -->
            <div class="text-center pt-2 text-xs text-slate-500 dark:text-slate-400">
                {{ __("Don't have an account?") }}
                <a href="{{ route('register') }}" class="font-bold text-[#018C52] hover:text-[#EB730E] ml-1 transition-colors">
                    {{ __('Sign Up') }}
                </a>
            </div>

        </form>

    </div>

</div>
@endsection
