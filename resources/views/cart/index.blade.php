@extends('layouts.app')

@section('content')
<div class="space-y-8 max-w-5xl mx-auto">

    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white tracking-tight flex items-center gap-3">
                <span>🛒</span> {{ __('Your Shopping Cart') }}
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                {{ __('Explore our catalog and add delicious products!') }}
            </p>
        </div>

        @if(count($cart) > 0)
            <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('{{ __('Are you sure you want to delete this product?') }}')">
                @csrf
                <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold glass-btn text-[#EB730E] hover:bg-[#EB730E]/15 border-[#EB730E]/30">
                    🗑️ {{ __('Clear Cart') }}
                </button>
            </form>
        @endif
    </div>

    @if (count($cart) > 0)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Cart Items List (2 Columns on large screens) -->
            <div class="lg:col-span-2 space-y-4">
                @foreach ($cart as $id => $item)
                    <div class="glass-card rounded-3xl p-4 sm:p-5 flex flex-col sm:flex-row items-center gap-4 justify-between border border-[#018C52]/20 dark:border-white/15">
                        
                        <!-- Thumbnail & Title -->
                        <div class="flex items-center gap-4 w-full sm:w-auto">
                            <div class="w-20 h-20 rounded-2xl overflow-hidden bg-white dark:bg-[#0F172A] shrink-0 border border-[#018C52]/20 dark:border-white/10 p-1.5 flex items-center justify-center">
                                <img src="{{ str_starts_with($item['image'] ?? '', 'http') ? $item['image'] : asset(ltrim($item['image'] ?? 'images/products/default.png', '/')) }}" alt="{{ $item['name'] }}" class="w-full h-full object-contain" onerror="this.src='{{ asset('images/products/default.png') }}'">
                            </div>
                            <div>
                                <span class="text-[11px] font-black text-[#018C52] uppercase tracking-wider">
                                    {{ $item['category'] ?? '' }}
                                </span>
                                <h3 class="font-extrabold text-slate-900 dark:text-white text-base">{{ $item['name'] }}</h3>
                                <div class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 font-medium">
                                    {{ number_format($item['price'], 2) }} {{ __('TMT') }} / {{ $item['unit'] ?? 'pcs' }}
                                </div>
                            </div>
                        </div>

                        <!-- Quantity Selector & Line Total -->
                        <div class="flex items-center justify-between sm:justify-end gap-6 w-full sm:w-auto pt-2 sm:pt-0 border-t sm:border-t-0 border-slate-200 dark:border-white/10">
                            
                            <!-- Quantity Form -->
                            <form action="{{ route('cart.update') }}" method="POST" class="flex items-center glass-panel rounded-xl border border-[#018C52]/20 dark:border-white/20 p-1">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $id }}">
                                <button type="submit" name="quantity" value="{{ max(1, $item['quantity'] - 1) }}" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-600 dark:text-slate-300 hover:text-white hover:bg-[#018C52] transition-all text-sm font-bold">
                                    -
                                </button>
                                <span class="w-10 text-center text-xs font-black text-slate-900 dark:text-white">
                                    {{ $item['quantity'] }}
                                </span>
                                <button type="submit" name="quantity" value="{{ $item['quantity'] + 1 }}" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-600 dark:text-slate-300 hover:text-white hover:bg-[#018C52] transition-all text-sm font-bold">
                                    +
                                </button>
                            </form>

                            <!-- Line Total -->
                            <div class="text-right min-w-[80px]">
                                <div class="text-base font-black text-[#018C52]">
                                    {{ number_format($item['price'] * $item['quantity'], 2) }}
                                </div>
                                <div class="text-[10px] text-[#EB730E] font-bold">{{ __('TMT') }}</div>
                            </div>

                            <!-- Remove Button -->
                            <form action="{{ route('cart.remove') }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $id }}">
                                <button type="submit" class="p-2 rounded-xl text-slate-400 hover:text-[#EB730E] hover:bg-[#EB730E]/10 transition-colors" title="{{ __('Delete') }}">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>

                        </div>

                    </div>
                @endforeach
            </div>

            <!-- Order Summary Card (Glassmorphic) -->
            <div class="lg:col-span-1">
                <div class="glass-panel rounded-3xl p-6 space-y-6 sticky top-28 border border-[#018C52]/20 dark:border-white/20">
                    <h3 class="text-lg font-black text-slate-900 dark:text-white tracking-tight border-b border-slate-200 dark:border-white/10 pb-4">
                        {{ __('Subtotal') }}
                    </h3>

                    <div class="space-y-3 text-sm">
                        <div class="flex items-center justify-between text-slate-600 dark:text-slate-300 font-medium">
                            <span>{{ __('Subtotal') }}</span>
                            <span class="font-bold text-slate-900 dark:text-white">{{ number_format($subtotal, 2) }} {{ __('TMT') }}</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-600 dark:text-slate-300 font-medium">
                            <span>{{ __('Delivery Fee') }}</span>
                            <span class="text-[#018C52] font-black uppercase text-xs">{{ __('Free') }}</span>
                        </div>
                        <div class="pt-3 border-t border-slate-200 dark:border-white/10 flex items-baseline justify-between">
                            <span class="text-base font-bold text-slate-900 dark:text-white">{{ __('Total') }}</span>
                            <div class="text-right">
                                <span class="text-2xl font-black text-[#018C52]">{{ number_format($total, 2) }}</span>
                                <span class="text-sm font-bold text-[#EB730E] ml-1">{{ __('TMT') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Checkout Button: auth-aware -->
                    @auth
                        <button 
                            type="button" 
                            onclick="openCheckoutModal()" 
                            class="w-full py-4 rounded-2xl glass-btn-primary font-black text-sm flex items-center justify-center gap-2 shadow-xl group"
                        >
                            <span>{{ __('Proceed to Checkout') }}</span>
                            <svg class="w-4 h-4 text-white group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </button>
                    @else
                        <a 
                            href="{{ route('login', ['redirect' => 'cart']) }}"
                            class="w-full py-4 rounded-2xl glass-btn-primary font-black text-sm flex items-center justify-center gap-2 shadow-xl"
                        >
                            🔐 {{ __('Login to Order') }}
                        </a>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 text-center leading-relaxed font-medium">
                            {{ __('You need to be logged in to place an order.') }}
                        </p>
                    @endauth

                    <div class="text-[11px] text-slate-500 dark:text-slate-400 text-center leading-relaxed">
                        🛡️ {{ __('Cash or card on delivery') }}. {{ __('Within 45 minutes across the city') }}.
                    </div>
                </div>
            </div>

        </div>
    @else
        <!-- Empty Cart -->
        <div class="text-center py-20 glass-panel rounded-3xl p-10 border border-[#018C52]/20 max-w-md mx-auto space-y-5">
            <div class="w-20 h-20 rounded-3xl bg-slate-100 dark:bg-white/5 border border-[#018C52]/20 flex items-center justify-center text-4xl mx-auto">
                🛒
            </div>
            <h2 class="text-2xl font-black text-slate-900 dark:text-white">{{ __('Cart is empty') }}</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                {{ __('Explore our catalog and add delicious products!') }}
            </p>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-8 py-3.5 rounded-2xl glass-btn-primary font-bold text-sm shadow-lg">
                <span>{{ __('Continue Shopping') }}</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
        </div>
    @endif

</div>

<!-- Glassmorphism Checkout Modal Popup (only shown when logged in) -->
@auth
<div id="checkoutModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md animate-fade-in overflow-y-auto">
    <div class="relative w-full max-w-xl glass-modal rounded-3xl p-6 sm:p-8 border border-[#018C52]/30 dark:border-white/20 shadow-2xl my-8">
        
        <!-- Modal Header -->
        <div class="flex items-center justify-between pb-4 border-b border-slate-200 dark:border-white/10 mb-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#018C52] flex items-center justify-center text-xl text-white">
                    🛍️
                </div>
                <div>
                    <h3 class="text-xl font-black text-slate-900 dark:text-white tracking-tight">{{ __('Quick Checkout') }}</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ __('Confirm Order') }} ({{ count($cart) }} {{ __('Item') }})</p>
                </div>
            </div>
            <button type="button" onclick="closeCheckoutModal()" class="w-8 h-8 rounded-full glass-btn flex items-center justify-center text-slate-600 dark:text-slate-300 hover:text-[#EB730E] text-sm">
                ✕
            </button>
        </div>

        <!-- Checkout Form -->
        <form action="{{ route('order.checkout') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Full Name -->
            <div>
                <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
                    {{ __('Full Name') }} <span class="text-[#018C52]">*</span>
                </label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    required 
                    value="{{ old('name', Auth::user()->name ?? '') }}" 
                    placeholder="Merdan Amanow" 
                    class="w-full glass-input rounded-2xl px-4 py-3 text-sm placeholder-slate-400 font-medium"
                >
            </div>

            <!-- Phone Number -->
            <div>
                <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
                    {{ __('Phone Number') }} <span class="text-[#018C52]">*</span>
                </label>
                <input 
                    type="tel" 
                    id="phone" 
                    name="phone" 
                    required 
                    value="{{ old('phone', '+993 6') }}" 
                    placeholder="+993 65 123456" 
                    class="w-full glass-input rounded-2xl px-4 py-3 text-sm placeholder-slate-400 font-medium"
                >
            </div>

            <!-- Delivery Address -->
            <div>
                <label for="delivery_address" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
                    {{ __('Delivery Address') }} <span class="text-[#018C52]">*</span>
                </label>
                <textarea 
                    id="delivery_address" 
                    name="delivery_address" 
                    rows="2" 
                    required 
                    placeholder="Aşgabat ş., Magtymguly şaýoly, jaý 12, öý 34" 
                    class="w-full glass-input rounded-2xl px-4 py-3 text-sm placeholder-slate-400 font-medium"
                >{{ old('delivery_address') }}</textarea>
            </div>

            <!-- Payment Method Selection -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
                    {{ __('Payment Method') }}
                </label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="flex items-center gap-2 p-3 rounded-2xl glass-card border border-[#018C52]/20 dark:border-white/20 cursor-pointer hover:border-[#018C52] transition-all">
                        <input type="radio" name="payment_method" value="cash" checked class="text-[#018C52] focus:ring-[#018C52]">
                        <span class="text-xs font-bold text-slate-800 dark:text-white">💵 {{ __('Cash on Delivery') }}</span>
                    </label>
                    <label class="flex items-center gap-2 p-3 rounded-2xl glass-card border border-[#018C52]/20 dark:border-white/20 cursor-pointer hover:border-[#018C52] transition-all">
                        <input type="radio" name="payment_method" value="card" class="text-[#018C52] focus:ring-[#018C52]">
                        <span class="text-xs font-bold text-slate-800 dark:text-white">💳 {{ __('Card on Delivery') }}</span>
                    </label>
                </div>
            </div>

            <!-- Order Notes (optional) -->
            <div>
                <label for="notes" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
                    {{ __('Order Notes') }}
                </label>
                <input 
                    type="text" 
                    id="notes" 
                    name="notes" 
                    value="{{ old('notes') }}" 
                    placeholder="E.g., call before delivery, intercom is working" 
                    class="w-full glass-input rounded-2xl px-4 py-2.5 text-sm placeholder-slate-400 font-medium"
                >
            </div>

            <!-- Price Breakdown in Modal -->
            <div class="pt-3 border-t border-slate-200 dark:border-white/10 flex items-center justify-between text-sm">
                <span class="text-slate-600 dark:text-slate-300 font-semibold">{{ __('Total') }}:</span>
                <span class="text-xl font-black text-[#018C52]">{{ number_format($total ?? 0, 2) }} {{ __('TMT') }}</span>
            </div>

            <!-- Action Buttons -->
            <div class="pt-4 flex items-center gap-3">
                <button type="button" onclick="closeCheckoutModal()" class="w-1/3 py-3.5 rounded-2xl glass-btn text-xs font-bold text-slate-700 dark:text-slate-300 hover:text-[#EB730E]">
                    {{ __('Cancel') }}
                </button>
                <button type="submit" class="w-2/3 py-3.5 rounded-2xl glass-btn-primary text-xs font-black flex items-center justify-center gap-2 shadow-xl">
                    <span>{{ __('Confirm Order') }}</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </button>
            </div>

        </form>

    </div>
</div>
@endauth
@endsection
