@extends('admin.layout')

@section('title', 'Categories')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div class="relative">
        <input type="text" placeholder="Search categories..." class="pl-10 pr-4 py-2 border border-stone-200 rounded-xl text-sm focus:outline-none focus:border-stone-900 focus:ring-1 focus:ring-stone-900">
        <svg class="w-4 h-4 absolute left-3 top-3 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="bg-stone-900 text-white px-6 py-2 rounded-xl text-sm font-medium hover:bg-stone-800 transition-colors shadow-sm flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Add Category
    </a>
</div>

<div class="bg-white rounded-2xl border border-stone-100 overflow-hidden">
    <table class="w-full text-left text-sm text-stone-600">
        <thead class="bg-stone-50 border-b border-stone-100 font-medium uppercase tracking-wider text-xs">
            <tr>
                <th class="px-6 py-4">Category</th>
                <th class="px-6 py-4">Slug</th>
                <th class="px-6 py-4 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-50">
            @forelse($categories as $category)
            <tr class="hover:bg-stone-50/50 transition-colors">
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-stone-100 object-cover overflow-hidden">
                            @if($category->image_path)
                                <img src="{{ asset('storage/' . $category->image_path) }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-stone-300 text-xs">Img</div>
                            @endif
                        </div>
                        <span class="font-medium text-stone-800">{{ $category->name }}</span>
                    </div>
                </td>
                <td class="px-6 py-4 text-stone-400 font-mono text-xs">{{ $category->slug }}</td>
                <td class="px-6 py-4 text-right">
                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('admin.categories.edit', $category) }}" class="text-stone-400 hover:text-stone-900 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        </a>
                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this category?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-stone-400 hover:text-red-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="px-6 py-12 text-center text-stone-400 italic font-serif">
                    No categories found. Start by adding one.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4">
        {{ $categories->links() }}
    </div>
</div>
@endsection
