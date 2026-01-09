@extends('admin.layout')

@section('title', 'Products')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-10">
    <form action="{{ route('admin.products.index') }}" method="GET" class="relative group w-full md:w-auto">
        <input type="text" 
               name="search" 
               value="{{ request('search') }}"
               placeholder="Search products, orders, or categories..." 
               class="w-full md:w-[450px] pl-12 pr-6 py-3.5 border border-slate-200 rounded-2xl text-base focus:outline-none focus:border-terracotta focus:ring-4 focus:ring-terracotta/5 transition-all shadow-sm bg-white placeholder:text-slate-400">
        
        <div class="absolute left-4 top-1/2 -translate-y-1/2">
            <svg class="w-5 h-5 text-slate-400 group-focus-within:text-terracotta transition-colors" 
                 fill="none" 
                 stroke="currentColor" 
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
        </div>

        <div class="hidden md:flex absolute right-4 top-1/2 -translate-y-1/2 items-center gap-1 bg-slate-100 px-2 py-1 rounded border border-slate-200 pointer-events-none">
            <span class="text-[10px] font-sans text-slate-500">⌘</span>
            <span class="text-[10px] font-sans text-slate-500">K</span>
        </div>
    </form>

    <a href="{{ route('admin.products.create') }}" class="w-full md:w-auto bg-terracotta text-white px-8 py-3.5 rounded-2xl text-sm font-bold hover:bg-terracotta/90 transition-all shadow-lg shadow-terracotta/20 flex items-center justify-center gap-3 active:scale-95 whitespace-nowrap">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        Add New Kaftan
    </a>
</div>

<div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
    <table class="w-full text-left text-sm text-slate-600">
        <thead class="bg-slate-50 border-b border-slate-100 font-medium uppercase tracking-wider text-xs">
            <tr>
                <th class="px-6 py-4">Product</th>
                <th class="px-6 py-4">Category</th>
                <th class="px-6 py-4">Price</th>
                <th class="px-6 py-4">Stock</th>
                <th class="px-6 py-4 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-50">
            @forelse($products as $product)
            <tr class="hover:bg-slate-50/50 transition-colors">
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-slate-100 object-cover overflow-hidden">
                            @if($product->image_path)
                                <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-300 text-xs">Img</div>
                            @endif
                        </div>
                        <span class="font-medium text-slate-800">{{ $product->name }}</span>
                    </div>
                </td>
                <td class="px-6 py-4">{{ $product->categoryRef->name ?? 'None' }}</td>
                <td class="px-6 py-4 font-playfair">{{ number_format($product->price, 2) }} MAD</td>
                <td class="px-6 py-4">
                    <span class="{{ $product->stock > 0 ? 'text-green-600' : 'text-red-500' }}">
                        {{ $product->stock }} in stock
                    </span>
                </td>
                <td class="px-6 py-4 text-right">
                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('admin.products.edit', $product) }}" class="text-slate-400 hover:text-terracotta transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        </a>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-slate-400 hover:text-red-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                    No kaftans found. Start by adding one.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4">
        {{ $products->links() }}
    </div>
</div>
@endsection
