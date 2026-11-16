@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white tracking-tight flex items-center gap-3">
                <span>📦</span> {{ __('My Orders') }}
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1 font-medium">
                {{ __('Your order history') }}
            </p>
        </div>
    </div>

    @if ($orders->count() > 0)
        <div class="space-y-4">
            @foreach ($orders as $order)
                <div class="glass-card rounded-3xl p-5 sm:p-6 border border-[#018C52]/20 dark:border-white/15 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div class="space-y-2">
                        <div class="flex items-center gap-3">
                            <span class="text-base font-black text-slate-900 dark:text-white">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</span>
                            @php
                                $statusClasses = [
                                    'pending' => 'bg-[#EB730E]/15 text-[#EB730E] border-[#EB730E]/40',
                                    'processing' => 'bg-[#018C52]/15 text-[#018C52] border-[#018C52]/40',
                                    'completed' => 'bg-[#018C52]/20 text-[#018C52] border-[#018C52]/50',
                                    'cancelled' => 'bg-[#EB730E]/20 text-[#EB730E] border-[#EB730E]/50',
                                ];
                            @endphp
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $statusClasses[$order->status] ?? 'bg-slate-100 dark:bg-white/10 text-slate-700 dark:text-white' }}">
                                {{ ucfirst(__($order->status)) }}
                            </span>
                        </div>
                        <div class="text-xs text-slate-500 dark:text-slate-400 font-medium">
                            {{ $order->created_at->format('d.m.Y H:i') }} • {{ $order->items->count() }} {{ __('Item') }}
                        </div>
                        <div class="text-xs text-slate-600 dark:text-slate-300 truncate max-w-md">
                            📍 {{ $order->delivery_address }}
                        </div>
                    </div>

                    <div class="flex sm:flex-col items-center sm:items-end justify-between w-full sm:w-auto gap-3 pt-3 sm:pt-0 border-t sm:border-t-0 border-slate-200 dark:border-white/10">
                        <div>
                            <span class="text-xl font-black text-[#018C52]">{{ number_format($order->total_amount, 2) }}</span>
                            <span class="text-xs font-bold text-[#EB730E] ml-0.5">{{ __('TMT') }}</span>
                        </div>

                        <a href="{{ route('orders.show', $order) }}" class="px-4 py-2 rounded-xl text-xs font-bold glass-btn text-[#018C52] hover:bg-[#018C52] hover:text-white border-[#018C52]/20 dark:border-white/20">
                            {{ __('Order Items') }} →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pt-4">
            {{ $orders->links() }}
        </div>
    @else
        <div class="text-center py-20 glass-panel rounded-3xl p-10 border border-[#018C52]/20 max-w-md mx-auto space-y-4">
            <div class="text-5xl">📦</div>
            <h3 class="text-xl font-black text-slate-900 dark:text-white">{{ __('No orders yet') }}</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">{{ __('Explore our catalog and add delicious products!') }}</p>
            <a href="{{ route('home') }}" class="inline-block px-6 py-2.5 rounded-2xl glass-btn-primary text-xs font-bold shadow-lg">
                {{ __('Catalog') }}
            </a>
        </div>
    @endif

</div>
@endsection
