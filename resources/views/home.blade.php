@extends('layouts.app')

@section('content')
<div class="space-y-8 sm:space-y-10">

    <!-- Hero Glassmorphism Section -->
    <div class="relative rounded-3xl p-5 sm:p-12 glass-panel overflow-hidden border border-[#018C52]/25 dark:border-white/15">
        <div class="absolute -right-16 -bottom-16 w-80 h-80 bg-[#018C52]/20 rounded-full blur-2xl pointer-events-none"></div>
        <div class="absolute -left-16 -top-16 w-80 h-80 bg-[#EB730E]/15 rounded-full blur-2xl pointer-events-none"></div>
        <div class="relative z-10 max-w-3xl space-y-4 sm:space-y-6">
            <div class="inline-flex items-center gap-2 px-3 py-1 sm:px-3.5 sm:py-1.5 rounded-full bg-[#018C52]/15 border border-[#018C52]/30 text-[#018C52] text-[10px] sm:text-xs font-black uppercase tracking-wider backdrop-blur-md">
                🌿 {{ __('Eco Organic') }} • 100% Fresh
            </div>
            
            <h1 class="text-2xl sm:text-5xl font-black text-slate-900 dark:text-white tracking-tight leading-tight">
                {{ __('Fresh & Organic Products Delivered to Your Door') }}
            </h1>

            <p class="text-slate-600 dark:text-slate-300 text-xs sm:text-base leading-relaxed max-w-2xl font-medium">
                {{ __('Premium quality groceries, fruits, vegetables and daily essentials with fast contactless delivery.') }}
            </p>

            <!-- Search Bar in Glassmorphic Style -->
            <form action="{{ route('home') }}" method="GET" class="flex flex-col sm:flex-row gap-2.5 sm:gap-3 pt-1 sm:pt-2">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                @if(request('sort'))
                    <input type="hidden" name="sort" value="{{ request('sort') }}">
                @endif

                <div class="relative flex-1">
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}" 
                        placeholder="{{ __('Search products...') }}" 
                        class="w-full glass-input rounded-2xl pl-11 pr-4 py-3 sm:py-3.5 text-xs sm:text-sm placeholder-slate-400 font-medium shadow-inner"
                    >
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    @if(request('search'))
                        <a href="{{ route('home', request()->except('search')) }}" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-white text-xs">
                            ✕
                        </a>
                    @endif
                </div>

                <button type="submit" class="glass-btn-primary px-6 sm:px-8 py-3 sm:py-3.5 rounded-2xl font-black text-xs sm:text-sm flex items-center justify-center gap-2 shadow-lg">
                    <span>{{ __('Search') }}</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </button>
            </form>
        </div>
    </div>

    <!-- Category Pills Filter Bar -->
    <div class="space-y-3 sm:space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-lg sm:text-xl font-black text-slate-900 dark:text-white tracking-tight flex items-center gap-2">
                <span>📁</span> {{ __('All Categories') }}
            </h2>
            
            <!-- Sort dropdown -->
            <form action="{{ route('home') }}" method="GET" class="flex items-center gap-2">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                @if(request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                @endif
                
                <label for="sort" class="text-xs font-bold text-slate-500 dark:text-slate-400 hidden sm:inline">{{ __('Sort by') }}:</label>
                <select name="sort" id="sort" onchange="this.form.submit()" class="glass-input rounded-xl px-2.5 py-1 sm:px-3 sm:py-1.5 text-xs font-bold cursor-pointer">
                    <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>{{ __('Latest') }}</option>
                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>{{ __('Price: Low to High') }}</option>
                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>{{ __('Price: High to Low') }}</option>
                </select>
            </form>
        </div>

        <!-- Category Horizontal Scroll / Pills -->
        <div class="flex items-center gap-2 sm:gap-2.5 overflow-x-auto touch-pan-x snap-x pb-2 scrollbar-none -mx-4 px-4 sm:mx-0 sm:px-0">
            <a 
                href="{{ route('home', request()->except('category', 'page')) }}" 
                class="shrink-0 snap-start px-4 py-2 sm:px-5 sm:py-2.5 rounded-2xl text-xs font-black whitespace-nowrap transition-all duration-200 border {{ !request('category') ? 'bg-[#018C52] text-white border-[#018C52] shadow-lg shadow-[#018C52]/30' : 'glass-btn border-[#018C52]/20 dark:border-white/15 text-slate-700 dark:text-slate-300 hover:text-[#018C52] dark:hover:text-white' }}"
            >
                🌟 {{ __('All Categories') }}
            </a>

            @foreach ($categories as $category)
                <a 
                    href="{{ route('home', array_merge(request()->except('page'), ['category' => $category->slug])) }}" 
                    class="shrink-0 snap-start px-4 py-2 sm:px-5 sm:py-2.5 rounded-2xl text-xs font-bold whitespace-nowrap flex items-center gap-1.5 sm:gap-2 transition-all duration-200 border {{ request('category') === $category->slug ? 'bg-[#018C52] text-white border-[#018C52] shadow-lg shadow-[#018C52]/30' : 'glass-btn border-[#018C52]/20 dark:border-white/15 text-slate-700 dark:text-slate-300 hover:text-[#018C52] dark:hover:text-white' }}"
                >
                    <span>{{ $category->icon ?? '🛒' }}</span>
                    <span>{{ $category->name }}</span>
                    <span class="text-[10px] px-1.5 py-0.5 rounded-full {{ request('category') === $category->slug ? 'bg-white/30 text-white font-extrabold' : 'bg-[#EB730E]/15 text-[#EB730E] font-bold' }}">
                        {{ $category->products_count }}
                    </span>
                </a>
            @endforeach
        </div>
    </div>

    <!-- Product Grid in Glassmorphism Cards (2 Columns on mobile phones, 4 on desktop!) -->
    <div class="space-y-6">
        @if ($products->count() > 0)
            <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-6">
                @foreach ($products as $product)
                    <div class="glass-card rounded-2xl sm:rounded-3xl p-3 sm:p-4 flex flex-col justify-between group overflow-hidden relative">
                        
                        <!-- Product Image -->
                        <div class="relative">
                            <div class="w-full h-36 sm:h-52 rounded-xl sm:rounded-2xl overflow-hidden bg-white dark:bg-[#0F172A] relative border border-[#018C52]/15 dark:border-white/10 p-2 sm:p-3 flex items-center justify-center">
                                <img 
                                    src="{{ str_starts_with($product->image ?? '', 'http') ? $product->image : asset(ltrim($product->image ?? 'images/products/default.png', '/')) }}" 
                                    alt="{{ $product->name }}" 
                                    class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500"
                                    loading="lazy"
                                    onerror="this.src='{{ asset('images/products/default.png') }}'"
                                >
                            </div>

                            @if($product->is_featured)
                                <div class="absolute top-2 right-2 sm:top-3 sm:right-3">
                                    <span class="sm:hidden w-6 h-6 rounded-full text-[10px] font-black bg-[#EB730E] text-white shadow-md flex items-center justify-center" title="{{ __('Featured Products') }}">
                                        ★
                                    </span>
                                    <span class="hidden sm:inline-flex px-2.5 py-1 rounded-full text-[10px] font-black bg-[#EB730E] text-white shadow-md">
                                        ★ {{ __('Featured Products') }}
                                    </span>
                                </div>
                            @endif
                        </div>

                        <!-- Product Content -->
                        <div class="pt-2.5 sm:pt-4 pb-2 flex-1 flex flex-col justify-between space-y-1.5 sm:space-y-2">
                            <div>
                                <span class="inline-block px-2 py-0.5 rounded-full text-[9px] sm:text-[10px] font-bold bg-[#018C52]/10 text-[#018C52] mb-1 max-w-full truncate">
                                    {{ $product->category->name }}
                                </span>
                                <h3 class="font-black text-slate-900 dark:text-white text-xs sm:text-base group-hover:text-[#018C52] transition-colors line-clamp-2 leading-snug">
                                    {{ $product->name }}
                                </h3>
                                <p class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400 line-clamp-2 mt-1 leading-relaxed font-medium">
                                    {{ $product->description }}
                                </p>
                            </div>

                            <!-- Price and Unit -->
                            <div class="pt-1.5 sm:pt-2 flex flex-col sm:flex-row sm:items-baseline justify-between gap-1">
                                <div>
                                    <span class="text-base sm:text-xl font-black text-[#018C52]">
                                        {{ number_format($product->price, 2) }}
                                    </span>
                                    <span class="text-[10px] sm:text-xs font-bold text-[#EB730E] ml-0.5">
                                        {{ __('TMT') }}
                                    </span>
                                    <span class="text-[9px] sm:text-[11px] text-slate-400 font-medium">
                                        / {{ $product->unit }}
                                    </span>
                                </div>

                                <span class="text-[10px] sm:text-[11px] font-bold text-[#018C52] flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#018C52] animate-pulse shrink-0"></span>
                                    <span>{{ __('In Stock') }}</span>
                                </span>
                            </div>
                        </div>

                        <!-- Add to Cart Form (Interactive Glass Button) -->
                        <form action="{{ route('cart.add') }}" method="POST" class="ajax-add-to-cart pt-1.5 sm:pt-2">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button 
                                type="submit" 
                                class="w-full py-2.5 sm:py-3 rounded-xl sm:rounded-2xl glass-btn font-extrabold text-[11px] sm:text-xs flex items-center justify-center gap-1.5 sm:gap-2 hover:bg-[#018C52] hover:border-[#018C52] hover:text-white transition-all shadow-md group/btn"
                            >
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-[#018C52] group-hover/btn:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                <span>{{ __('Add to Cart') }}</span>
                            </button>
                        </form>

                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="pt-6 sm:pt-8">
                {{ $products->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-20 glass-panel rounded-3xl p-8 border border-[#018C52]/20 max-w-lg mx-auto space-y-4">
                <div class="text-6xl">🔍</div>
                <h3 class="text-xl font-black text-slate-900 dark:text-white">{{ __('No products found') }}</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    {{ __('Explore our catalog and add delicious products!') }}
                </p>
                <a href="{{ route('home') }}" class="inline-block px-6 py-2.5 rounded-2xl glass-btn text-xs font-bold text-[#018C52]">
                    {{ __('Reset') }}
                </a>
            </div>
        @endif
    </div>

</div>
@endsection
