@extends('layouts.app')

@section('content')
<div class="bg-white min-h-screen selection:bg-stone-200" x-data="{ mobileFiltersOpen: false }">
    
    <header class="pt-32 pb-16 border-b border-stone-100">
        <div class="max-w-screen-2xl mx-auto px-8 lg:px-16">
            <nav class="flex text-[10px] uppercase tracking-[0.3em] text-stone-400 mb-8 font-medium">
                <a href="/" class="hover:text-stone-900 transition-colors">Home</a>
                <span class="mx-3">/</span>
                <span class="text-stone-900">The Collection</span>
            </nav>
            <div class="max-w-3xl">
                <h1 class="text-5xl md:text-7xl font-serif font-light text-stone-900 leading-tight mb-6">
                    Curated <span class="italic text-stone-500">Excellence</span>
                </h1>
                <p class="text-lg text-stone-500 font-light leading-relaxed max-w-xl">
                    A tribute to Moroccan heritage through the lens of modern luxury. Hand-selected fabrics, timeless silhouettes.
                </p>
            </div>
        </div>
    </header>

    <main class="max-w-screen-2xl mx-auto px-8 lg:px-16 py-12">
        <div class="flex flex-col lg:flex-row gap-16">
            
            <aside class="hidden lg:block w-64 flex-shrink-0">
                <form action="{{ route('shop.index') }}" method="GET" id="filterForm" class="sticky top-32 space-y-12">
                    
                    <section>
                        <h3 class="text-[11px] uppercase tracking-[0.3em] font-bold text-stone-900 mb-6">Category</h3>
                        <div class="space-y-4">
                            <label class="flex items-center group cursor-pointer text-sm">
                                <input type="radio" name="category" value="all" class="sr-only" {{ request('category') == 'all' || !request('category') ? 'checked' : '' }} onchange="this.form.submit()">
                                <span class="w-1.5 h-1.5 rounded-full border border-stone-300 mr-3 group-hover:border-stone-900 transition-all {{ request('category') == 'all' || !request('category') ? 'bg-stone-900 border-stone-900' : '' }}"></span>
                                <span class="{{ request('category') == 'all' || !request('category') ? 'text-stone-900 font-medium' : 'text-stone-500' }} group-hover:text-stone-900 transition-colors">All Collections</span>
                            </label>
                            @foreach($categories as $category)
                            <label class="flex items-center group cursor-pointer text-sm">
                                <input type="radio" name="category" value="{{ $category->slug }}" class="sr-only" {{ request('category') == $category->slug ? 'checked' : '' }} onchange="this.form.submit()">
                                <span class="w-1.5 h-1.5 rounded-full border border-stone-300 mr-3 group-hover:border-stone-900 transition-all {{ request('category') == $category->slug ? 'bg-stone-900 border-stone-900' : '' }}"></span>
                                <span class="capitalize {{ request('category') == $category->slug ? 'text-stone-900 font-medium' : 'text-stone-500' }} group-hover:text-stone-900 transition-colors">{{ $category->name }}</span>
                            </label>
                            @endforeach
                        </div>
                    </section>


                </form>
            </aside>

            <div class="flex-1">
                <div class="flex justify-between items-center mb-12 pb-6 border-b border-stone-100">
                    <span class="text-[10px] uppercase tracking-[0.2em] text-stone-400 font-semibold">
                        Found {{ $products->total() }} pieces
                    </span>
                    <button @click="mobileFiltersOpen = true" class="lg:hidden text-[10px] uppercase tracking-[0.2em] font-bold border-b border-stone-900 pb-0.5">
                        Filters
                    </button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-x-10 gap-y-20">
                    @forelse($products as $product)
                    <div class="group">
                        <div class="relative overflow-hidden bg-stone-100 aspect-[4/5] mb-6">
                            @if($product->stock <= 0)
                            <div class="absolute top-4 left-4 z-20">
                                <span class="px-4 py-1.5 bg-stone-900/80 backdrop-blur-md text-white text-[9px] uppercase tracking-[0.2em] font-bold">
                                    Out of Stock
                                </span>
                            </div>
                            @endif

                            <a href="{{ route('shop.show', $product->id) }}" class="block w-full h-full">
                                <img src="{{ $product->image_path ? asset('storage/' . $product->image_path) : 'https://images.unsplash.com/photo-1583391725988-6623910c81da?q=80&w=800' }}" 
                                     alt="{{ $product->name }}" 
                                     class="w-full h-full object-cover transition-transform duration-[2s] ease-out group-hover:scale-110 {{ $product->stock <= 0 ? 'grayscale opacity-60' : '' }}">
                            </a>
                            
                            <div class="absolute inset-0 bg-stone-900/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            
                            <div class="absolute bottom-0 left-0 right-0 p-6 translate-y-full group-hover:translate-y-0 transition-transform duration-500 ease-out bg-stone-900/10 backdrop-blur-sm">
                                <div class="flex flex-col gap-3">
                                    <a href="{{ route('shop.show', $product->id) }}" class="block w-full py-4 bg-white text-stone-900 text-center text-[10px] uppercase tracking-[0.2em] font-bold shadow-xl hover:bg-stone-50 transition-colors">
                                        View Details
                                    </a>
                                    @if($product->stock > 0)
                                    <a href="{{ route('cart.add', $product->id) }}" class="block w-full py-4 bg-stone-900 text-white text-center text-[10px] uppercase tracking-[0.2em] font-bold shadow-xl hover:bg-stone-800 transition-colors border border-stone-800">
                                        Add to Bag
                                    </a>
                                    @else
                                    <button disabled class="block w-full py-4 bg-stone-200 text-stone-400 text-center text-[10px] uppercase tracking-[0.2em] font-bold shadow-xl cursor-not-allowed border border-stone-200">
                                        Unavailable
                                    </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex justify-between items-start px-1">
                            <div>
                                <h3 class="text-sm font-light text-stone-900 tracking-wide mb-1 transition-colors">
                                    {{ $product->name }}
                                </h3>
                                <p class="text-[10px] uppercase tracking-[0.2em] text-stone-400 font-medium">
                                    {{ $product->categoryRef->name ?? 'Authentic' }}
                                </p>
                            </div>
                            <p class="text-sm text-stone-900 font-medium tracking-tighter">{{ number_format($product->price, 0) }} MAD</p>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full py-32 text-center">
                        <p class="font-serif italic text-2xl text-stone-300">No pieces found in this selection.</p>
                        <a href="{{ route('shop.index') }}" class="mt-6 inline-block text-[10px] uppercase tracking-[0.2em] border-b border-stone-900 pb-1">View All Pieces</a>
                    </div>
                    @endforelse
                </div>

                <div class="mt-24 pt-12 border-t border-stone-100">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </main>

    <div x-show="mobileFiltersOpen" 
         x-cloak
         class="fixed inset-0 z-[60] lg:hidden">
        
        <div class="absolute inset-0 bg-stone-900/40 backdrop-blur-sm transition-opacity" 
             x-show="mobileFiltersOpen" 
             x-transition:enter="ease-out duration-300" 
             x-transition:enter-start="opacity-0" 
             x-transition:enter-end="opacity-100" 
             x-transition:leave="ease-in duration-200" 
             x-transition:leave-start="opacity-100" 
             x-transition:leave-end="opacity-0"
             @click="mobileFiltersOpen = false"></div>
        
        <div class="absolute right-0 top-0 bottom-0 w-full max-w-xs bg-white shadow-2xl p-10"
             x-show="mobileFiltersOpen"
             x-transition:enter="transition ease-in-out duration-500 transform"
             x-transition:enter-start="translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in-out duration-500 transform"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="translate-x-full">
             
            <div class="flex justify-between items-center mb-12">
                <h2 class="text-xs uppercase tracking-[0.4em] font-bold">Filters</h2>
                <button @click="mobileFiltersOpen = false" class="text-stone-400 hover:text-stone-900 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke-width="1.2"/></svg>
                </button>
            </div>
            
            <form action="{{ route('shop.index') }}" method="GET" class="space-y-10">
                <div>
                    <h3 class="text-[10px] uppercase tracking-[0.3em] font-bold text-stone-900 mb-6">Category</h3>
                    <div class="space-y-4">
                        @foreach($categories as $category)
                        <label class="flex items-center text-sm">
                            <input type="radio" name="category" value="{{ $category->slug }}" class="text-stone-900 focus:ring-stone-900 border-stone-300" {{ request('category') == $category->slug ? 'checked' : '' }}>
                            <span class="ml-3 text-stone-600 capitalize">{{ $category->name }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <button type="submit" class="w-full bg-stone-900 text-white py-4 text-[10px] uppercase tracking-[0.2em] font-bold">
                    Apply Filters
                </button>
            </form>
        </div>
    </div>
</div>

<style>
    [x-cloak] { display: none !important; }
</style>
@endsection