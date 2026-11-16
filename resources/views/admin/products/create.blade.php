@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight flex items-center gap-3">
                <span class="text-[#018C52]">➕</span> {{ __('Add New Product') }}
            </h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 font-medium">
                {{ __('Product Management') }}
            </p>
        </div>

        <a href="{{ route('admin.products.index') }}" class="px-4 py-2 rounded-xl text-xs font-bold glass-btn text-slate-600 dark:text-slate-300 hover:text-[#018C52] border border-[#018C52]/20 dark:border-white/20">
            ← {{ __('Back to List') }}
        </a>
    </div>

    <div class="glass-modal rounded-3xl p-6 sm:p-8 border border-[#018C52]/25 dark:border-white/20 shadow-2xl">
        <form action="{{ route('admin.products.store') }}" method="POST" class="space-y-4">
            @csrf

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
                    value="{{ old('name') }}" 
                    placeholder="Fresh Organic Pomegranates" 
                    class="w-full glass-input rounded-2xl px-4 py-3 text-sm placeholder-slate-400 font-medium"
                >
            </div>

            <!-- Category & Unit -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="category_id" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
                        {{ __('Category') }} <span class="text-[#018C52]">*</span>
                    </label>
                    <select id="category_id" name="category_id" required class="w-full glass-input rounded-2xl px-4 py-3 text-sm cursor-pointer font-medium">
                        <option value="">{{ __('Select category') }}</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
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
                        value="{{ old('unit', 'kg') }}" 
                        placeholder="kg, pcs, pack, liter" 
                        class="w-full glass-input rounded-2xl px-4 py-3 text-sm placeholder-slate-400 font-medium"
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
                        value="{{ old('price') }}" 
                        placeholder="25.50" 
                        class="w-full glass-input rounded-2xl px-4 py-3 text-sm placeholder-slate-400 font-medium"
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
                        value="{{ old('stock', 50) }}" 
                        placeholder="50" 
                        class="w-full glass-input rounded-2xl px-4 py-3 text-sm placeholder-slate-400 font-medium"
                    >
                </div>
            </div>

            <!-- Image URL -->
            <div>
                <label for="image" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
                    {{ __('Image URL') }}
                </label>
                <input 
                    type="text" 
                    id="image" 
                    name="image" 
                    value="{{ old('image', '/images/products/default.svg') }}" 
                    placeholder="/images/products/default.svg" 
                    class="w-full glass-input rounded-2xl px-4 py-3 text-sm placeholder-slate-400 font-medium"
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
                    placeholder="Crisp, fresh and delicious..." 
                    class="w-full glass-input rounded-2xl px-4 py-3 text-sm placeholder-slate-400 font-medium"
                >{{ old('description') }}</textarea>
            </div>

            <!-- Is Featured Checkbox -->
            <div class="flex items-center">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} class="rounded text-[#018C52] focus:ring-[#018C52] bg-white/10 border-slate-300 dark:border-white/20">
                    <span class="text-xs text-slate-700 dark:text-slate-200 font-bold">★ {{ __('Is Featured') }}</span>
                </label>
            </div>

            <!-- Submit -->
            <div class="pt-4 flex items-center justify-end gap-3">
                <a href="{{ route('admin.products.index') }}" class="px-5 py-3 rounded-2xl glass-btn text-xs font-bold text-slate-600 dark:text-slate-300 hover:text-white border border-slate-200 dark:border-white/20">
                    {{ __('Cancel') }}
                </a>
                <button type="submit" class="px-7 py-3 rounded-2xl glass-btn-primary text-xs font-black shadow-xl">
                    {{ __('Save Product') }}
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
