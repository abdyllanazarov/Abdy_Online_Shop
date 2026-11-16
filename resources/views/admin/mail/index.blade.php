@extends('layouts.app')

@section('content')
<div class="space-y-8 max-w-4xl mx-auto">

    <!-- Top Breadcrumb & Navigation -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-bold text-slate-500 mb-1">
                <a href="{{ route('admin.products.index') }}" class="hover:text-[#018C52]">⚡ {{ __('Admin Panel') }}</a>
                <span>/</span>
                <span class="text-[#018C52]">📧 {{ __('Gmail SMTP Settings') }}</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white tracking-tight">
                {{ __('Gmail SMTP & Verification Code Settings') }}
            </h1>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.products.index') }}" class="px-4 py-2 rounded-2xl glass-btn text-xs font-bold text-slate-700 dark:text-slate-200 hover:text-[#018C52]">
                ← {{ __('Back to Products') }}
            </a>
        </div>
    </div>

    <!-- Alert / Errors -->
    @if ($errors->has('mail_error'))
        <div class="p-4 rounded-2xl bg-[#EB730E]/10 border border-[#EB730E]/30 text-[#EB730E] text-xs font-semibold leading-relaxed shadow-lg">
            ⚠️ {{ $errors->first('mail_error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- Instructions Card (1 Column) -->
        <div class="md:col-span-1 space-y-4">
            <div class="glass-panel rounded-3xl p-6 border border-[#018C52]/20 space-y-4">
                <div class="flex items-center gap-2 text-sm font-black text-[#018C52]">
                    <span>🔒</span>
                    <span>Google App Password</span>
                </div>
                
                <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed font-medium">
                    Google disables regular passwords for SMTP. You need to generate a 16-character <strong>App Password</strong>:
                </p>

                <ol class="text-xs text-slate-600 dark:text-slate-300 space-y-2 list-decimal list-inside font-medium leading-relaxed">
                    <li>Go to <a href="https://myaccount.google.com/security" target="_blank" class="text-[#018C52] font-bold underline">Google Security</a></li>
                    <li>Ensure <strong>2-Step Verification</strong> is ON</li>
                    <li>Search for <strong>"App passwords"</strong> (Пароли приложений)</li>
                    <li>Create a password named <code>Abdy Market</code></li>
                    <li>Copy the 16 letters and paste them here!</li>
                </ol>

                <div class="p-3 rounded-2xl bg-[#018C52]/10 border border-[#018C52]/20 text-[11px] text-[#018C52] font-bold">
                    💡 Once saved and verified, password reset codes will be sent directly to user Gmail inboxes!
                </div>
            </div>
        </div>

        <!-- Form Card (2 Columns) -->
        <div class="md:col-span-2">
            <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-[#018C52]/20 shadow-xl space-y-6">
                
                <div class="flex items-center justify-between border-b border-slate-200 dark:border-white/10 pb-4">
                    <div>
                        <h2 class="text-lg font-black text-slate-900 dark:text-white">
                            {{ __('Configure Gmail SMTP') }}
                        </h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            Host: <code>smtp.gmail.com</code> | Port: <code>587 (TLS)</code>
                        </p>
                    </div>

                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $settings['password_set'] ? 'bg-[#018C52]/15 text-[#018C52] border border-[#018C52]/30' : 'bg-[#EB730E]/15 text-[#EB730E] border border-[#EB730E]/30' }}">
                        {{ $settings['password_set'] ? '● ' . __('Configured') : '○ ' . __('Not Connected') }}
                    </span>
                </div>

                <form action="{{ route('admin.mail.update') }}" method="POST" class="space-y-5">
                    @csrf

                    <!-- Gmail Address -->
                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                            {{ __('Your Gmail Address (Sender)') }} *
                        </label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            required 
                            value="{{ old('email', $settings['username'] ?: 'abdyllanazarov3@gmail.com') }}" 
                            placeholder="your.account@gmail.com" 
                            class="w-full glass-input rounded-2xl px-4 py-3 text-sm font-medium"
                        >
                    </div>

                    <!-- App Password -->
                    <div>
                        <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                            {{ __('16-Character Google App Password') }} *
                        </label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            required 
                            placeholder="xxxx xxxx xxxx xxxx" 
                            class="w-full glass-input rounded-2xl px-4 py-3 text-sm font-mono tracking-wider"
                        >
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">
                            {{ __('Generated in your Google Account (Пароль приложения).') }}
                        </p>
                    </div>

                    <!-- Test Recipient -->
                    <div>
                        <label for="test_recipient" class="block text-xs font-bold uppercase tracking-wider text-[#018C52] mb-1.5">
                            {{ __('Send Test Email To') }} *
                        </label>
                        <input 
                            type="email" 
                            id="test_recipient" 
                            name="test_recipient" 
                            required 
                            value="{{ old('test_recipient', $settings['username'] ?: 'abdyllanazarov3@gmail.com') }}" 
                            placeholder="abdyllanazarov3@gmail.com" 
                            class="w-full glass-input rounded-2xl px-4 py-3 text-sm font-medium border-[#018C52]/40"
                        >
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">
                            {{ __('We will immediately send a verification code to this address to confirm delivery.') }}
                        </p>
                    </div>

                    <!-- Submit / Test Button -->
                    <div class="pt-2">
                        <button 
                            type="submit" 
                            class="w-full py-3.5 rounded-2xl glass-btn-primary font-black text-sm flex items-center justify-center gap-2 shadow-xl"
                        >
                            <span>🚀</span>
                            <span>{{ __('Test Gmail Connection & Save Settings') }}</span>
                        </button>
                    </div>
                </form>

            </div>
        </div>

    </div>

</div>
@endsection

