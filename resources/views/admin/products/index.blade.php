@extends('layouts.app')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">

    <!-- Page Header & Action -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white tracking-tight flex items-center gap-3">
                <span class="text-[#EB730E]">⚡</span> {{ __('Product Management') }}
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1 font-medium">
                {{ __('Admin Panel') }} — {{ $products->total() }} {{ __('Item') }}
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.mail.index') }}" class="inline-flex items-center gap-2 px-4 py-3 rounded-2xl glass-btn border border-[#018C52]/30 text-slate-800 dark:text-white hover:text-[#018C52] font-black text-xs shadow-md">
                <span>📧</span>
                <span>{{ __('Gmail Settings') }}</span>
            </a>
            <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl glass-btn-primary font-black text-xs shadow-lg">
                <span>+ {{ __('Add New Product') }}</span>
            </a>
        </div>
    </div>

    <!-- Filters Bar -->
    <div class="glass-panel rounded-2xl p-4 border border-[#018C52]/20 dark:border-white/15">
        <form action="{{ route('admin.products.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="{{ __('Search products...') }}" 
                    class="w-full glass-input rounded-xl px-4 py-2.5 text-xs placeholder-slate-400"
                >
            </div>

            <div>
                <select name="category_id" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs cursor-pointer font-medium">
                    <option value="">{{ __('All Categories') }}</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="px-5 py-2.5 rounded-xl glass-btn font-bold text-xs text-[#018C52] hover:bg-[#018C52] hover:text-white">
                    {{ __('Filter') }}
                </button>
                <a href="{{ route('admin.products.index') }}" class="px-4 py-2.5 rounded-xl glass-btn text-xs text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-white">
                    {{ __('Reset') }}
                </a>
            </div>
        </form>
    </div>

    <!-- Products Table -->
    <div class="glass-panel rounded-3xl overflow-hidden border border-[#018C52]/20 dark:border-white/15 shadow-2xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-200 dark:border-white/10 bg-slate-50/80 dark:bg-white/5 text-slate-600 dark:text-slate-300 uppercase tracking-wider font-extrabold">
                        <th class="p-4">{{ __('Item') }}</th>
                        <th class="p-4">{{ __('Category') }}</th>
                        <th class="p-4">{{ __('Price') }}</th>
                        <th class="p-4">{{ __('Stock') }}</th>
                        <th class="p-4">{{ __('Is Featured') }}</th>
                        <th class="p-4 text-right">{{ __('Action') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-white/10">
                    @forelse ($products as $prod)
                        <tr class="hover:bg-slate-50/60 dark:hover:bg-white/5 transition-colors">
                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-xl overflow-hidden bg-white dark:bg-[#0F172A] shrink-0 border border-[#018C52]/20 dark:border-white/10 p-1 flex items-center justify-center">
                                        <img src="{{ str_starts_with($prod->image ?? '', 'http') ? $prod->image : asset(ltrim($prod->image ?? 'images/products/default.png', '/')) }}" alt="{{ $prod->name }}" class="w-full h-full object-contain" onerror="this.src='{{ asset('images/products/default.png') }}'">
                                    </div>
                                    <div>
                                        <div class="font-extrabold text-slate-900 dark:text-white text-sm">{{ $prod->name }}</div>
                                        <div class="text-[11px] text-slate-400 line-clamp-1 max-w-xs font-medium">{{ $prod->description }}</div>
                                    </div>
                                </div>
                            </td>

                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-[#018C52]/10 text-[#018C52] border border-[#018C52]/20">
                                    {{ $prod->category->name }}
                                </span>
                            </td>

                            <td class="p-4 font-black text-[#018C52] text-sm">
                                {{ number_format($prod->price, 2) }} <span class="text-[#EB730E] text-xs font-bold">{{ __('TMT') }}</span> <span class="text-slate-400 text-xs font-normal">/ {{ $prod->unit }}</span>
                            </td>

                            <td class="p-4">
                                <span class="font-bold {{ $prod->stock > 10 ? 'text-[#018C52]' : 'text-[#EB730E]' }}">
                                    {{ $prod->stock }} {{ $prod->unit }}
                                </span>
                            </td>

                            <td class="p-4">
                                @if($prod->is_featured)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-[#EB730E] text-white shadow-sm">
                                        ★ {{ __('Featured Products') }}
                                    </span>
                                @else
                                    <span class="text-slate-400 text-xs">—</span>
                                @endif
                            </td>

                            <td class="p-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.products.edit', $prod) }}" class="p-2 rounded-xl glass-btn text-slate-600 dark:text-slate-300 hover:text-[#018C52]" title="{{ __('Edit') }}">
                                        ✏️
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $prod) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure you want to delete this product?') }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 rounded-xl glass-btn text-[#EB730E] hover:text-white hover:bg-[#EB730E]" title="{{ __('Delete') }}">
                                            🗑️
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-400">
                                {{ __('No products found') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div class="p-4 border-t border-slate-200 dark:border-white/10">
                {{ $products->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
