@extends('admin.layout')

@section('title', 'Edit Category: ' . $category->name)

@section('content')
<form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data" class="max-w">
    @csrf
    @method('PATCH')
    <div class="space-y-6">
        <div>
            <label class="block text-sm font-medium text-stone-700 mb-2">Category Name</label>
            <input type="text" name="name" value="{{ $category->name }}" required class="w-full px-4 py-2 border border-stone-200 rounded-xl focus:outline-none focus:border-stone-900 focus:ring-1 focus:ring-stone-900 transition-shadow">
        </div>

<div>
    <label class="block text-sm font-medium text-stone-700 mb-2">Category Image</label>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @if($category->image_path)
        <div class="flex flex-col gap-2">
            <span class="text-[10px] uppercase font-bold text-stone-400 tracking-wider">Current Image</span>
            <div class="h-48 w-full rounded-xl border border-stone-200 overflow-hidden bg-stone-50 flex items-center justify-center">
                <img src="{{ asset('storage/' . $category->image_path) }}" alt="{{ $category->name }}" class="w-full h-full object-contain initial-img">
            </div>
        </div>
        @endif

        <div class="flex flex-col gap-2">
            <span class="text-[10px] uppercase font-bold text-stone-400 tracking-wider">New Selection</span>
            <div class="preview-container border-2 border-dashed border-stone-200 rounded-xl hover:border-stone-900/50 transition-all cursor-pointer bg-stone-50/30 h-48 flex items-center justify-center relative overflow-hidden">
                <input type="file" name="image" class="hidden image-input" id="imageInput" accept="image/*">
                
                <label for="imageInput" class="cursor-pointer w-full h-full flex flex-col items-center justify-center p-4">
                    <div class="placeholder-info text-center">
                        <svg class="w-6 h-6 mx-auto text-stone-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        <span class="text-xs text-stone-500 font-medium">Click to change</span>
                    </div>

                    <img src="#" alt="New Preview" class="hidden w-full h-full object-contain preview-img bg-white">
                </label>
            </div>
        </div>
    </div>
</div>

        <div class="pt-4 flex justify-end gap-3">
            <a href="{{ route('admin.categories.index') }}" class="px-6 py-2 rounded-xl text-sm font-medium text-stone-600 hover:bg-stone-50 transition-colors">Cancel</a>
            <button type="submit" class="bg-stone-900 text-white px-8 py-2 rounded-xl text-sm font-medium hover:bg-stone-800 transition-colors shadow-lg">Update Category</button>
        </div>
    </div>
</form>
@endsection
