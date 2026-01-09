@extends('layouts.app')

@section('content')
<div class="bg-white selection:bg-stone-200">
    <section class="relative min-h-screen flex items-center overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/hero_main.jpg') }}" 
                 alt="Moroccan Kaftan Luxury" 
                 class="w-full h-full object-cover object-center scale-105 animate-slow-zoom">
            <div class="absolute inset-0 bg-stone-900/40 lg:bg-stone-900/20"></div>
        </div>

        <div class="relative z-10 max-w-screen-2xl mx-auto px-8 lg:px-16 w-full pt-20">
            <div class="max-w-3xl text-white">
                <span class="inline-block text-[11px] uppercase tracking-[0.5em] font-bold mb-6 animate-fade-in text-stone-200">
                    Collection Privée 2026
                </span>
                <h1 class="text-6xl md:text-8xl lg:text-9xl font-serif font-light leading-[0.9] mb-8 animate-slide-up">
                    Modern <br>
                    <span class="italic text-stone-300">Majesty</span>
                </h1>
                <p class="text-lg text-stone-100 font-light leading-relaxed max-w-md mb-12 animate-slide-up delay-200">
                    Discover the essence of Moroccan haute couture. Each piece is a hand-woven masterpiece designed for the timeless woman.
                </p>
                <div class="flex flex-wrap gap-6 animate-slide-up delay-300">
                    <a href="{{ route('shop.index') }}" 
                       class="px-12 py-5 bg-white text-stone-900 text-[10px] uppercase tracking-[0.3em] font-bold hover:bg-stone-200 transition-all duration-500 shadow-2xl">
                        Shop The Collection
                    </a>
                </div>
            </div>
        </div>

        <div class="absolute bottom-12 left-1/2 -translate-x-1/2 flex flex-col items-center gap-4 opacity-60">
            <div class="w-px h-12 bg-white animate-bounce"></div>
        </div>
    </section>

    <section class="py-24 bg-white border-b border-stone-100">
        <div class="max-w-screen-2xl mx-auto px-8 lg:px-16">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 justify-center">
                @foreach($categories as $category)
                <a href="{{ route('shop.index', ['category' => $category->slug]) }}" class="relative group h-[400px] overflow-hidden">
                    <img src="{{ $category->image_path ? asset('storage/' . $category->image_path) : 'https://images.unsplash.com/photo-1594434151370-984489a7f340?q=80&w=800' }}" 
                         class="w-full h-full object-cover transition-all duration-700 group-hover:scale-110">
                    <div class="absolute inset-0 flex items-center justify-center">
                        <span class="text-white text-[11px] uppercase tracking-[0.4em] font-bold border-b border-white pb-2 transition-all duration-500 group-hover:tracking-[0.6em]">{{ $category->name }}</span>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-32 bg-white">
        <div class="max-w-screen-2xl mx-auto px-8 lg:px-16">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-20 gap-8">
                <div>
                    <h2 class="text-4xl md:text-5xl font-serif font-light text-stone-900 mb-4">Latest Creations</h2>
                    <div class="w-20 h-0.5 bg-stone-900"></div>
                </div>
                <a href="{{ route('shop.index') }}" class="text-[11px] uppercase tracking-[0.3em] text-stone-400 hover:text-stone-900 font-bold border-b border-stone-200 pb-1 transition-all">
                    View Entire Catalog
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-x-12 gap-y-20">
                @foreach($latestProducts as $product)
                <div class="group">
                    <div class="relative aspect-[3/4] overflow-hidden bg-stone-100 mb-8">
                        @if($product->stock <= 0)
                        <div class="absolute top-4 left-4 z-20">
                            <span class="px-4 py-1.5 bg-stone-900/80 backdrop-blur-md text-white text-[9px] uppercase tracking-[0.2em] font-bold">
                                Out of Stock
                            </span>
                        </div>
                        @endif

                        <img src="{{ $product->image_path ? asset('storage/' . $product->image_path) : 'https://images.unsplash.com/photo-1583391725988-6623910c81da?q=80&w=800' }}" 
                             alt="{{ $product->name }}" 
                             class="w-full h-full object-cover transition-transform duration-[3s] ease-out group-hover:scale-110 {{ $product->stock <= 0 ? 'grayscale opacity-60' : '' }}">
                        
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
                    <div class="flex justify-between items-start px-2">
                        <div>
                            <h3 class="text-lg font-serif text-stone-900 mb-1 tracking-wide">{{ $product->name }}</h3>
                            <p class="text-[9px] uppercase tracking-[0.2em] {{ $product->stock <= 0 ? 'text-red-400' : 'text-stone-400' }} font-bold">
                                {{ $product->stock <= 0 ? 'Out of Stock' : 'Available Now' }}
                            </p>
                        </div>
                        <span class="text-stone-900 font-light tracking-tighter">{{ number_format($product->price, 0) }} MAD</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-20 bg-stone-900 text-stone-400 border-t border-stone-800">
        <div class="max-w-screen-2xl mx-auto px-8 lg:px-16 grid grid-cols-1 md:grid-cols-4 gap-12 text-center">
            <div class="space-y-3">
                <p class="text-white text-[10px] uppercase tracking-[0.3em] font-bold">Worldwide Shipping</p>
                <p class="text-xs font-light">Direct from Marrakech to your door</p>
            </div>
            <div class="space-y-3">
                <p class="text-white text-[10px] uppercase tracking-[0.3em] font-bold">Ethical Artisanry</p>
                <p class="text-xs font-light">Supporting local families since 2026</p>
            </div>
            <div class="space-y-3">
                <p class="text-white text-[10px] uppercase tracking-[0.3em] font-bold">Bespoke Fitting</p>
                <p class="text-xs font-light">Tailored to your exact measurements</p>
            </div>
            <div class="space-y-3">
                <p class="text-white text-[10px] uppercase tracking-[0.3em] font-bold">Secure Payment</p>
                <p class="text-xs font-light">Encrypted SSL protection</p>
            </div>
        </div>
    </section>

    <section class="py-32 bg-[#f9f8f6] text-center px-8">
        <div class="max-w-xl mx-auto">
            <h2 class="text-3xl md:text-5xl font-serif font-light text-stone-900 mb-6 italic">Join the Inner Circle</h2>
            <p class="text-stone-500 font-light mb-10">Sign up for early access to our Ramadan collection and private sales.</p>
            <form class="flex flex-col sm:flex-row gap-4">
                <input type="email" placeholder="Email address" class="flex-1 bg-transparent border-b border-stone-300 py-4 focus:outline-none focus:border-stone-900 text-stone-900 transition-colors">
                <button class="bg-stone-900 text-white px-10 py-4 text-[10px] uppercase tracking-[0.3em] font-bold hover:bg-stone-800 transition-colors">Subscribe</button>
            </form>
        </div>
    </section>
</div>

<style>
    @keyframes slow-zoom { 0% { transform: scale(1); } 100% { transform: scale(1.1); } }
    .animate-slow-zoom { animation: slow-zoom 20s ease-out infinite alternate; }
    .animate-slide-up { animation: slideUp 1s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
    @keyframes slideUp { from { transform: translateY(30px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
</style>
@endsection