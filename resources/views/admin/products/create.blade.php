@extends('admin.layout')

@section('title', 'Add New Kaftan')

@section('content')
<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="max-w">
    @csrf
    <div class="space-y-6">
        <!-- Basic Info -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-2">Product Name</label>
                <input type="text" name="name" required class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:outline-none focus:border-terracotta focus:ring-1 focus:ring-terracotta transition-shadow">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Category</label>
                <select name="category_id" class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:outline-none focus:border-terracotta focus:ring-1 focus:ring-terracotta bg-white">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Price (MAD)</label>
                <input type="number" step="0.01" name="price" required class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:outline-none focus:border-terracotta focus:ring-1 focus:ring-terracotta">
            </div>
        </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Stock</label>
                <input type="number" name="stock" value="1" class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:outline-none focus:border-terracotta focus:ring-1 focus:ring-terracotta">
            </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Description</label>
            <textarea name="description" rows="4" class="w-full px-4 py-2 border border-slate-200 rounded-xl focus:outline-none focus:border-terracotta focus:ring-1 focus:ring-terracotta"></textarea>
        </div>

<div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start">
    
    <div class="md:col-span-5">
        <label class="block text-sm font-medium text-slate-700 mb-2">Main Product Image</label>
        <div class="preview-container border-2 border-dashed border-slate-200 rounded-xl hover:border-terracotta/50 transition-all cursor-pointer relative h-[400px] flex items-center justify-center bg-slate-50 overflow-hidden">
            <input type="file" name="image" class="hidden image-input" id="imageInput" accept="image/*">
            <label for="imageInput" class="cursor-pointer w-full h-full flex items-center justify-center p-2">
                <div class="placeholder-info text-center">
                    <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span class="text-sm text-slate-500 font-semibold">Main Image</span>
                </div>
                <img src="#" alt="Preview" class="hidden w-full h-full object-contain preview-img">
            </label>
        </div>
    </div>

    <div class="md:col-span-7">
        <label class="block text-sm font-medium text-slate-700 mb-2">Gallery Photos</label>
        <div class="grid grid-cols-2 gap-4 h-[400px]">
            @for ($i = 1; $i <= 3; $i++)
            <div class="preview-container border-2 border-dashed border-slate-200 rounded-xl hover:border-terracotta/50 transition-all cursor-pointer flex items-center justify-center bg-slate-50 overflow-hidden relative {{ $i == 3 ? 'col-span-2 h-[190px]' : 'h-[190px]' }}">
                <input type="file" name="image_{{ $i }}" class="hidden image-input" id="imageInput{{ $i }}" accept="image/*">
                <label for="imageInput{{ $i }}" class="cursor-pointer w-full h-full flex items-center justify-center p-2">
                    <div class="placeholder-info text-center">
                        <svg class="w-6 h-6 mx-auto text-slate-300 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        <span class="text-[11px] text-slate-400 font-bold uppercase">Img {{ $i }}</span>
                    </div>
                    <img src="#" alt="Preview" class="hidden w-full h-full object-contain preview-img">
                </label>
            </div>
            @endfor
        </div>
    </div>

</div>

        <div class="pt-4 flex justify-end gap-3">
            <a href="{{ route('admin.products.index') }}" class="px-6 py-2 rounded-xl text-sm font-medium text-slate-600 hover:bg-slate-50 transition-colors">Cancel</a>
            <button type="submit" class="bg-terracotta text-white px-8 py-2 rounded-xl text-sm font-medium hover:bg-terracotta/90 transition-colors shadow-lg shadow-terracotta/20">Save Product</button>
        </div>
    </div>
</form>
<script>
    document.querySelectorAll('.image-input').forEach(input => {
        input.addEventListener('change', function() {
            const file = this.files[0];
            const container = this.closest('.preview-container');
            const previewImg = container.querySelector('.preview-img');
            const placeholder = container.querySelector('.placeholder-info');

            if (file) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    // 1. Set l-source dyal img
                    previewImg.src = e.target.result;
                    // 2. Bin tswira o khabi l-icon/text
                    previewImg.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                    // 3. Change border color bach t-bayen success
                    container.classList.add('border-terracotta');
                    container.classList.remove('border-slate-200');
                }
                
                reader.readAsDataURL(file);
            }
        });
    });
</script>
@endsection
