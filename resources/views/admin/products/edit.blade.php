@extends('admin.layout')

@section('title', 'Edit Product')

@section('content')
<form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="max-w">
    @csrf
    @method('PUT')
    <div class="space-y-6">
        <!-- Basic Info -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-2">Product Name</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:outline-none focus:border-terracotta focus:ring-1 focus:ring-terracotta transition-shadow">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Category</label>
                <select name="category_id" class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:outline-none focus:border-terracotta focus:ring-1 focus:ring-terracotta bg-white">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Price (MAD)</label>
                <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:outline-none focus:border-terracotta focus:ring-1 focus:ring-terracotta">
            </div>
        </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Stock</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:outline-none focus:border-terracotta focus:ring-1 focus:ring-terracotta">
            </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Description</label>
            <textarea name="description" rows="4" class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:outline-none focus:border-terracotta focus:ring-1 focus:ring-terracotta">{{ old('description', $product->description) }}</textarea>
        </div>

<div class="grid grid-cols-1 md:grid-cols-12 gap-8 pt-6 border-t border-slate-100 items-start">
    <div class="md:col-span-5 flex flex-col">
        <label class="block text-sm font-medium text-slate-700 mb-4">Main Product Image</label>
        
        <div class="flex flex-col gap-4">
            @if($product->image_path)
                <div class="relative group w-24 h-24">
                    <img src="{{ asset('storage/' . $product->image_path) }}" alt="Current" class="w-full h-full object-cover rounded-xl shadow-sm border border-slate-200">
                    <div class="absolute -top-2 -right-2 bg-slate-800 text-white text-[8px] px-2 py-1 rounded-full uppercase font-bold">Current</div>
                </div>
            @endif

            <div class="preview-container border-2 border-dashed border-slate-200 rounded-xl hover:border-terracotta/50 transition-all cursor-pointer bg-slate-50/30 h-64 flex items-center justify-center relative overflow-hidden">
                <input type="file" name="image" class="hidden image-input" id="imageInput" accept="image/*">
                <label for="imageInput" class="cursor-pointer w-full h-full flex flex-col items-center justify-center p-4">
                    <div class="placeholder-info text-center">
                        <svg class="w-6 h-6 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span class="text-[11px] text-slate-500 font-medium">Click to Replace Main Image</span>
                    </div>
                    <img src="#" alt="New Preview" class="hidden w-full h-full object-contain preview-img">
                </label>
            </div>
        </div>
    </div>

    <div class="md:col-span-7">
        <label class="block text-sm font-medium text-slate-700 mb-4">Gallery Collection (3 slots)</label>
        <div class="grid grid-cols-3 gap-4">
            @for ($i = 1; $i <= 3; $i++)
            @php $path = "image_{$i}_path"; @endphp
            <div class="flex flex-col gap-3">
                <div class="preview-container aspect-square rounded-xl bg-slate-50 border-2 border-dashed border-slate-200 flex items-center justify-center relative overflow-hidden group">
                    <input type="file" name="image_{{ $i }}" class="hidden image-input" id="imageInput{{ $i }}" accept="image/*">
                    <label for="imageInput{{ $i }}" class="cursor-pointer w-full h-full flex items-center justify-center">
                        
                        @if($product->$path)
                            <img src="{{ asset('storage/' . $product->$path) }}" class="w-full h-full object-cover initial-img">
                            <div class="absolute inset-0 bg-black/20 group-hover:bg-black/40 transition-all flex items-center justify-center placeholder-info">
                                <span class="text-[8px] text-white font-bold uppercase tracking-widest bg-black/50 px-2 py-1 rounded">Edit</span>
                            </div>
                        @else
                            <div class="placeholder-info text-center">
                                <span class="text-[10px] text-slate-300 font-serif italic uppercase">Empty</span>
                            </div>
                        @endif

                        <img src="#" alt="New" class="hidden w-full h-full object-contain preview-img bg-white">
                    </label>
                </div>

                <div class="text-center">
                    <label for="imageInput{{ $i }}" class="cursor-pointer text-[9px] text-slate-400 uppercase tracking-widest font-bold hover:text-terracotta transition-colors">
                         Upload {{ $i }}
                    </label>
                </div>
            </div>
            @endfor
        </div>
    </div>
</div>

        <div class="pt-4 flex justify-end gap-3">
            <a href="{{ route('admin.products.index') }}" class="px-6 py-2 rounded-xl text-sm font-medium text-slate-600 hover:bg-slate-50 transition-colors">Cancel</a>
            <button type="submit" class="bg-terracotta text-white px-8 py-2 rounded-xl text-sm font-medium hover:bg-terracotta/90 transition-colors shadow-lg shadow-terracotta/20">Update Product</button>
        </div>
    </div>
</form>
@endsection
