@extends('layouts.app')

@section('content')
<div class="pt-32 pb-24 bg-white min-h-screen">
    <div class="max-w-7xl mx-auto px-6">
        
        <!-- Breadcrumbs -->
        <nav class="flex text-[10px] uppercase tracking-[0.3em] text-slate-400 mb-12 font-medium">
            <a href="/" class="hover:text-slate-900 transition-colors">Home</a>
            <span class="mx-3">/</span>
            <a href="{{ route('shop.index') }}" class="hover:text-slate-900 transition-colors">Shop</a>
            <span class="mx-3">/</span>
            <span class="text-slate-900">{{ $product->name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24">
            
            <!-- Image Gallery -->
            <div class="space-y-6" x-data="{ 
                mainImage: '{{ $product->image_path ? asset('storage/' . $product->image_path) : 'https://images.unsplash.com/photo-1583391725988-6623910c81da?q=80&w=800' }}',
                thumbnails: [
                    @if($product->image_path) { src: '{{ asset('storage/' . $product->image_path) }}' }, @endif
                    @if($product->image_1_path) { src: '{{ asset('storage/' . $product->image_1_path) }}' }, @endif
                    @if($product->image_2_path) { src: '{{ asset('storage/' . $product->image_2_path) }}' }, @endif
                    @if($product->image_3_path) { src: '{{ asset('storage/' . $product->image_3_path) }}' } @endif
                ]
            }">
                <div class="aspect-[3/4] bg-stone-50 overflow-hidden relative group rounded-2xl shadow-sm">
                    <img :src="mainImage" alt="{{ $product->name }}" class="w-full h-full object-cover transition-all duration-700">
                </div>
                
                <div class="grid grid-cols-4 gap-4">
                    <template x-for="(thumb, index) in thumbnails" :key="index">
                        <button @click="mainImage = thumb.src" 
                                class="aspect-square bg-stone-50 rounded-xl overflow-hidden border-2 transition-all duration-300"
                                :class="mainImage === thumb.src ? 'border-terracotta ring-2 ring-terracotta/20' : 'border-transparent hover:border-stone-200'">
                            <img :src="thumb.src" class="w-full h-full object-cover">
                        </button>
                    </template>
                </div>
            </div>

            <!-- Product Details -->
            <div class="flex flex-col justify-center h-full">
                <div>
                    <span class="inline-block px-3 py-1 bg-slate-100 text-[10px] uppercase tracking-[0.2em] font-bold text-slate-900 mb-6 font-serif">
                        {{ $product->categoryRef->name ?? 'Collection' }}
                    </span>
                    
                    <h1 class="text-4xl md:text-5xl font-serif font-light text-slate-900 mb-6 leading-tight">
                        {{ $product->name }}
                        @if($product->stock <= 0)
                        <span class="block mt-2 text-sm uppercase tracking-widest text-red-500 font-bold italic">Out of Stock</span>
                        @endif
                    </h1>
                    
                    <p class="text-3xl font-light text-slate-900 mb-8 border-b border-slate-100 pb-8">
                        {{ number_format($product->price, 0) }} MAD
                    </p>
                    
                    <div class="prose prose-slate prose-sm max-w-none text-slate-600 font-light mb-12 leading-relaxed">
                        <p>{{ $product->description ?? 'Expertly crafted from the finest materials, this piece embodies the rich heritage of Moroccan design. Featuring intricate embroidery and a silhouette that flows with grace.' }}</p>
                    </div>
                </div>

                <div class="space-y-4 pt-8">
                    @if($product->stock > 0)
                    <a href="{{ route('cart.add', ['product' => $product->id, 'checkout' => 1]) }}" class="block w-full py-5 bg-slate-900 text-white text-center text-[11px] uppercase tracking-[0.3em] font-bold hover:bg-slate-800 transition-all shadow-xl shadow-slate-200">
                        Order Now
                    </a>
                    @else
                    <button disabled class="block w-full py-5 bg-slate-100 text-slate-400 text-center text-[11px] uppercase tracking-[0.3em] font-bold cursor-not-allowed border border-slate-200">
                        Currently Unavailable
                    </button>
                    @endif
                    
                    <div class="grid grid-cols-3 gap-4 text-center text-[9px] uppercase tracking-widest text-slate-400 mt-8">
                         <div>
                            <span class="block text-slate-900 mb-1">Fabric</span>
                            {{ $product->fabric ?? 'Silk Blend' }}
                        </div>
                        <div>
                            <span class="block text-slate-900 mb-1">Origin</span>
                            Fez, Morocco
                        </div>
                        <div>
                             <span class="block text-slate-900 mb-1">Shipping</span>
                            Worldwide
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        @if($relatedProducts->count() > 0)
        <div class="mt-32 pt-16 border-t border-slate-100">
             <h2 class="text-2xl font-serif font-light text-slate-900 mb-12 text-center">You May Also Admire</h2>
             
             <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                 @foreach($relatedProducts as $related)
                 <div class="group">
                    <div class="relative aspect-[3/4] overflow-hidden bg-slate-50 mb-6">
                        <img src="{{ $related->image_path ? asset('storage/' . $related->image_path) : 'https://images.unsplash.com/photo-1544441893-675973e31985?q=80&w=600' }}" 
                             class="w-full h-full object-cover transition-transform duration-[2s] group-hover:scale-110">
                        <a href="{{ route('shop.show', $related->id) }}" class="absolute inset-0"></a>
                    </div>
                    <div class="text-center">
                        <h3 class="text-sm font-serif text-slate-900 mb-1 hover:text-terracotta transition-colors">
                            <a href="{{ route('shop.show', $related->id) }}">{{ $related->name }}</a>
                        </h3>
                        <p class="text-[10px] uppercase tracking-widest text-slate-400">{{ number_format($related->price, 0) }} MAD</p>
                    </div>
                 </div>
                 @endforeach
             </div>
        </div>
        @endif

    </div>
</div>
@endsection
