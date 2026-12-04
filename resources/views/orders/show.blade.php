@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto space-y-8">

    <!-- Success Celebration Card -->
    <div class="text-center p-8 sm:p-10 glass-panel rounded-3xl border border-[#018C52]/30 relative overflow-hidden space-y-4">
        <div class="w-16 h-16 rounded-full bg-[#018C52]/15 border border-[#018C52]/40 text-[#018C52] flex items-center justify-center text-3xl mx-auto shadow-lg shadow-[#018C52]/20 animate-bounce">
            ✓
        </div>
        
        <h1 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white tracking-tight">
            {{ __('Order Placed Successfully!') }}
        </h1>

        <p class="text-sm text-slate-600 dark:text-slate-300 max-w-lg mx-auto leading-relaxed font-medium">
            {{ __('Thank you for your order! We have received your order and are preparing it.') }}
        </p>

        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-white/80 dark:bg-white/10 border border-[#018C52]/30 text-xs font-mono font-bold text-[#018C52]">
            <span>{{ __('Order Number') }}:</span>
            <span class="text-slate-900 dark:text-white text-sm font-black">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</span>
        </div>
    </div>

    <!-- Order Details Glassmorphic Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <!-- Customer & Delivery Info -->
        <div class="glass-card rounded-3xl p-6 space-y-4 border border-[#018C52]/20 dark:border-white/15">
            <h3 class="text-sm font-black uppercase tracking-wider text-[#018C52] flex items-center gap-2">
                <span>📍</span> {{ __('Customer Information') }}
            </h3>

            <div class="space-y-3 text-xs">
                <div>
                    <span class="text-slate-500 dark:text-slate-400 block font-medium">{{ __('Full Name') }}</span>
                    <span class="font-extrabold text-slate-900 dark:text-white text-sm">{{ $order->name }}</span>
                </div>
                <div>
                    <span class="text-slate-500 dark:text-slate-400 block font-medium">{{ __('Phone Number') }}</span>
                    <span class="font-extrabold text-slate-900 dark:text-white text-sm">{{ $order->phone }}</span>
                </div>
                <div>
                    <span class="text-slate-500 dark:text-slate-400 block font-medium">{{ __('Delivery Address') }}</span>
                    <span class="font-semibold text-slate-700 dark:text-slate-200 leading-relaxed">{{ $order->delivery_address }}</span>
                </div>
                @if($order->notes)
                    <div>
                        <span class="text-slate-500 dark:text-slate-400 block font-medium">{{ __('Order Notes') }}</span>
                        <span class="font-normal text-slate-600 dark:text-slate-300 italic">{{ $order->notes }}</span>
                    </div>
                @endif
                <div>
                    <span class="text-slate-500 dark:text-slate-400 block font-medium">{{ __('Payment Method') }}</span>
                    <span class="font-bold text-[#018C52] uppercase">
                        {{ $order->payment_method === 'cash' ? __('Cash on Delivery') : __('Card on Delivery') }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Order Metadata & Status -->
        <div class="glass-card rounded-3xl p-6 space-y-4 border border-[#018C52]/20 dark:border-white/15 flex flex-col justify-between">
            <div class="space-y-4">
                <h3 class="text-sm font-black uppercase tracking-wider text-[#018C52] flex items-center gap-2">
                    <span>📋</span> {{ __('Order Status') }}
                </h3>

                <div class="space-y-3 text-xs">
                    <div>
                        <span class="text-slate-500 dark:text-slate-400 block font-medium">{{ __('Order Date') }}</span>
                        <span class="font-bold text-slate-900 dark:text-white">{{ $order->created_at->format('d.m.Y H:i') }}</span>
                    </div>
                    <div>
                        <span class="text-slate-500 dark:text-slate-400 block font-medium">{{ __('Order Status') }}</span>
                        <div class="mt-1">
                            @php
                                $statusClasses = [
                                    'pending' => 'bg-[#EB730E]/15 text-[#EB730E] border-[#EB730E]/40',
                                    'processing' => 'bg-[#018C52]/15 text-[#018C52] border-[#018C52]/40',
                                    'completed' => 'bg-[#018C52]/20 text-[#018C52] border-[#018C52]/50',
                                    'cancelled' => 'bg-[#EB730E]/20 text-[#EB730E] border-[#EB730E]/50',
                                ];
                            @endphp
                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold border {{ $statusClasses[$order->status] ?? 'bg-slate-100 dark:bg-white/10 text-slate-700 dark:text-white' }}">
                                {{ ucfirst(__($order->status)) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-200 dark:border-white/10 flex items-baseline justify-between">
                <span class="text-sm font-bold text-slate-600 dark:text-slate-300">{{ __('Total') }}:</span>
                <div>
                    <span class="text-2xl font-black text-[#018C52]">{{ number_format($order->total_amount, 2) }}</span>
                    <span class="text-sm font-bold text-[#EB730E] ml-1">{{ __('TMT') }}</span>
                </div>
            </div>
        </div>

    </div>

    <!-- Items List Card -->
    <div class="glass-panel rounded-3xl p-6 sm:p-8 space-y-4 border border-[#018C52]/20 dark:border-white/15">
        <h3 class="text-base font-black text-slate-900 dark:text-white tracking-tight flex items-center gap-2">
            <span>📦</span> {{ __('Order Items') }} ({{ $order->items->count() }})
        </h3>

        <div class="divide-y divide-slate-200 dark:divide-white/10">
            @foreach ($order->items as $item)
                <div class="py-3.5 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl overflow-hidden bg-white dark:bg-[#0F172A] shrink-0 border border-[#018C52]/20 dark:border-white/10 p-1 flex items-center justify-center">
                            <img src="{{ str_starts_with($item->product->image ?? '', 'http') ? $item->product->image : asset(ltrim($item->product->image ?? 'images/products/default.png', '/')) }}" alt="{{ $item->product->name ?? '' }}" class="w-full h-full object-contain" onerror="this.src='{{ asset('images/products/default.png') }}'">
                        </div>
                        <div>
                            <div class="text-sm font-bold text-slate-900 dark:text-white">{{ $item->product->name ?? 'Product' }}</div>
                            <div class="text-xs text-slate-500 dark:text-slate-400 font-medium">
                                {{ number_format($item->price, 2) }} {{ __('TMT') }} × {{ $item->quantity }}
                            </div>
                        </div>
                    </div>

                    <div class="text-right font-black text-[#018C52] text-sm">
                        {{ number_format($item->subtotal, 2) }} {{ __('TMT') }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Bottom Actions -->
    <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-2">
        <a href="{{ route('orders.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl glass-btn font-bold text-sm border border-[#018C52]/20 dark:border-white/20 hover:text-[#018C52]">
            📦 {{ __('My Orders') }}
        </a>
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-8 py-3.5 rounded-2xl glass-btn-primary font-bold text-sm shadow-xl">
            <span>{{ __('Continue Shopping') }}</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
        </a>
    </div>

</div>
@endsection
