@extends('admin.layout')

@section('title', 'Add New Category')

@section('content')
<form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="max-w">
    @csrf
    <div class="space-y-6">
        <div>
            <label class="block text-sm font-medium text-stone-700 mb-2">Category Name</label>
            <input type="text" name="name" required class="w-full px-4 py-2 border border-stone-200 rounded-xl focus:outline-none focus:border-stone-900 focus:ring-1 focus:ring-stone-900 transition-shadow">
        </div>

    <div>
        <label class="block text-sm font-medium text-stone-700 mb-2">Category Image</label>
        <div class="preview-container border-2 border-dashed border-stone-200 rounded-xl hover:border-stone-900/50 transition-all cursor-pointer bg-stone-50/50 relative h-64 flex items-center justify-center overflow-hidden">
            <input type="file" name="image" class="hidden image-input" id="imageInput" accept="image/*">
            
            <label for="imageInput" class="cursor-pointer w-full h-full flex flex-col items-center justify-center p-4">
                <div class="placeholder-info text-center">
                    <svg class="w-8 h-8 mx-auto text-stone-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span class="text-sm text-stone-500 font-medium">Click to upload image</span>
                </div>

                <img src="#" alt="Category Preview" class="hidden w-full h-full object-contain preview-img">
            </label>
        </div>
    </div>

        <div class="pt-4 flex justify-end gap-3">
            <a href="{{ route('admin.categories.index') }}" class="px-6 py-2 rounded-xl text-sm font-medium text-stone-600 hover:bg-stone-50 transition-colors">Cancel</a>
            <button type="submit" class="bg-stone-900 text-white px-8 py-2 rounded-xl text-sm font-medium hover:bg-stone-800 transition-colors shadow-lg">Save Category</button>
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
                    // Set image source
                    previewImg.src = e.target.result;
                    
                    // Show image, hide placeholder
                    previewImg.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                    
                    // Style l-container bach i-ban success
                    container.classList.add('border-solid', 'border-stone-900/30');
                    container.classList.remove('border-dashed');
                }
                reader.readAsDataURL(file);
            }
        });
    });
</script>
@endsection
