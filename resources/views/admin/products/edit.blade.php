@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight flex items-center gap-3">
                <span class="text-[#018C52]">✏️</span> {{ __('Edit Product') }}
            </h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 font-medium">
                {{ $product->name }}
            </p>
        </div>

        <a href="{{ route('admin.products.index') }}" class="px-4 py-2 rounded-xl text-xs font-bold glass-btn text-slate-600 dark:text-slate-300 hover:text-white border border-[#018C52]/20 dark:border-white/20">
            ← {{ __('Back to List') }}
        </a>
    </div>

    <div class="glass-modal rounded-3xl p-6 sm:p-8 border border-[#018C52]/25 dark:border-white/20 shadow-2xl">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <!-- Product Name -->
            <div>
                <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
                    {{ __('Product Name') }} <span class="text-[#018C52]">*</span>
                </label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    required 
                    value="{{ old('name', $product->name) }}" 
                    class="w-full glass-input rounded-2xl px-4 py-3 text-sm font-medium"
                >
            </div>

            <!-- Category & Unit -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="category_id" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
                        {{ __('Category') }} <span class="text-[#018C52]">*</span>
                    </label>
                    <select id="category_id" name="category_id" required class="w-full glass-input rounded-2xl px-4 py-3 text-sm cursor-pointer font-medium">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="unit" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
                        {{ __('Unit') }} <span class="text-[#018C52]">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="unit" 
                        name="unit" 
                        required 
                        value="{{ old('unit', $product->unit) }}" 
                        class="w-full glass-input rounded-2xl px-4 py-3 text-sm font-medium"
                    >
                </div>
            </div>

            <!-- Price & Stock -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="price" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
                        {{ __('Price') }} ({{ __('TMT') }}) <span class="text-[#018C52]">*</span>
                    </label>
                    <input 
                        type="number" 
                        step="0.01" 
                        id="price" 
                        name="price" 
                        required 
                        value="{{ old('price', $product->price) }}" 
                        class="w-full glass-input rounded-2xl px-4 py-3 text-sm font-medium"
                    >
                </div>

                <div>
                    <label for="stock" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
                        {{ __('Stock') }} <span class="text-[#018C52]">*</span>
                    </label>
                    <input 
                        type="number" 
                        id="stock" 
                        name="stock" 
                        required 
                        value="{{ old('stock', $product->stock) }}" 
                        class="w-full glass-input rounded-2xl px-4 py-3 text-sm font-medium"
                    >
                </div>
            </div>

            <!-- Image URL -->
            <div>
                <label for="image" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
                    {{ __('Image URL') }}
                </label>
                @if($product->image)
                    <div class="mb-2 w-20 h-20 rounded-xl overflow-hidden border border-[#018C52]/20 dark:border-white/10 bg-white dark:bg-[#0F172A] p-1 flex items-center justify-center">
                        <img src="{{ str_starts_with($product->image, 'http') ? $product->image : asset(ltrim($product->image, '/')) }}" alt="{{ $product->name }}" class="w-full h-full object-contain" onerror="this.src='{{ asset('images/products/default.png') }}'">
                    </div>
                @endif
                <input 
                    type="text" 
                    id="image" 
                    name="image" 
                    value="{{ old('image', $product->image) }}" 
                    class="w-full glass-input rounded-2xl px-4 py-3 text-sm font-medium"
                >
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
                    {{ __('Description') }}
                </label>
                <textarea 
                    id="description" 
                    name="description" 
                    rows="3" 
                    class="w-full glass-input rounded-2xl px-4 py-3 text-sm font-medium"
                >{{ old('description', $product->description) }}</textarea>
            </div>

            <!-- Is Featured Checkbox -->
            <div class="flex items-center">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }} class="rounded text-[#018C52] focus:ring-[#018C52] bg-white/10 border-slate-300 dark:border-white/20">
                    <span class="text-xs text-slate-700 dark:text-slate-200 font-bold">★ {{ __('Is Featured') }}</span>
                </label>
            </div>

            <!-- Submit -->
            <div class="pt-4 flex items-center justify-end gap-3">
                <a href="{{ route('admin.products.index') }}" class="px-5 py-3 rounded-2xl glass-btn text-xs font-bold text-slate-600 dark:text-slate-300 hover:text-white border border-[#018C52]/20 dark:border-white/20">
                    {{ __('Cancel') }}
                </a>
                <button type="submit" class="px-7 py-3 rounded-2xl glass-btn-primary text-xs font-black shadow-xl">
                    {{ __('Update Product') }}
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
