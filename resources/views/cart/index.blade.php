@extends('layouts.app')

@section('content')
<div class="pt-40 pb-24 min-h-screen bg-white selection:bg-stone-100">
    <div class="max-w-screen-2xl mx-auto px-8 lg:px-16">
        
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-4 border-b border-stone-100 pb-12">
            <div>
                <nav class="flex text-[10px] uppercase tracking-[0.3em] text-stone-400 mb-6 font-bold">
                    <a href="{{ route('shop.index') }}" class="hover:text-stone-900 transition-colors italic">Maison</a>
                    <span class="mx-3 text-stone-200">/</span>
                    <span class="text-stone-900">Your Selection</span>
                </nav>
                <h1 class="text-5xl md:text-7xl font-serif font-light text-stone-900 tracking-tight">
                    Shopping <span class="italic text-stone-400">Bag</span>
                </h1>
            </div>
            <div class="flex items-center gap-4">
                <span class="text-[10px] uppercase tracking-[0.2em] text-stone-500 font-bold bg-stone-50 px-4 py-2 rounded-full">
                    {{ count(session('cart', [])) }} Pieces
                </span>
            </div>
        </div>

        @if(session('cart') && count(session('cart')) > 0)
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-24">
            
            <div class="lg:col-span-7">
                <div class="divide-y divide-stone-100">
                    @foreach(session('cart') as $id => $details)
                    <div class="py-10 flex flex-col sm:flex-row gap-12 group transition-all duration-500">
                        <div class="w-full sm:w-56 aspect-[3/4] bg-stone-50 overflow-hidden flex-shrink-0 relative">
                            <a href="{{ route('shop.show', $id) }}" class="block w-full h-full">
                                <img src="{{ $details['image_path'] ? asset('storage/' . $details['image_path']) : 'https://images.unsplash.com/photo-1596489399477-8ee6273b06fd' }}" 
                                     alt="{{ $details['name'] }}" 
                                     class="w-full h-full object-cover grayscale-[30%] group-hover:grayscale-0 group-hover:scale-105 transition-all duration-[1.5s]">
                            </a>
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/5 transition-colors duration-500 pointer-events-none"></div>
                        </div>
                        
                        <div class="flex-1 flex flex-col justify-between py-2">
                            <div class="flex justify-between items-start">
                                <div class="space-y-2">
                                    <h3 class="font-serif text-3xl text-stone-900 leading-tight">
                                        <a href="{{ route('shop.show', $id) }}" class="hover:text-stone-500 transition-colors">{{ $details['name'] }}</a>
                                    </h3>
                                    <p class="text-[10px] uppercase tracking-[0.3em] text-stone-400 font-bold flex items-center gap-2">
                                        <span class="w-1 h-1 bg-stone-300 rounded-full"></span>
                                        {{ $details['fabric'] ?? 'Hand-woven Silk' }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <span class="text-xl font-light tracking-tighter text-stone-900">
                                        {{ number_format($details['price'] * $details['quantity'], 2) }} MAD
                                    </span>
                                </div>
                            </div>
                            
                            <div class="flex justify-between items-end mt-12">
                                <div class="flex items-center border border-stone-200 bg-white rounded-full overflow-hidden shadow-sm">
                                    <button class="w-10 h-10 flex items-center justify-center text-stone-400 hover:bg-stone-50 hover:text-stone-900 transition-all" onclick="updateQty(this, {{ $id }}, -1)">
                                        <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="3" d="M20 12H4"/></svg>
                                    </button>
                                    <input type="text" value="{{ $details['quantity'] }}" class="w-8 text-center border-none text-[11px] font-bold focus:ring-0 p-0 text-stone-900" readonly>
                                    <button class="w-10 h-10 flex items-center justify-center text-stone-400 hover:bg-stone-50 hover:text-stone-900 transition-all" onclick="updateQty(this, {{ $id }}, 1)">
                                        <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg>
                                    </button>
                                </div>

                                <form action="{{ route('cart.remove') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $id }}">
                                    <button class="group/btn flex flex-col items-center gap-1">
                                        <span class="text-[9px] uppercase tracking-[0.3em] text-stone-300 group-hover/btn:text-red-900 transition-colors font-bold">Remove</span>
                                        <div class="w-4 h-px bg-stone-200 group-hover/btn:bg-red-200 group-hover/btn:w-full transition-all duration-500"></div>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="bg-stone-50 rounded-[2.5rem] p-10 lg:p-16 sticky top-32 border border-stone-100/50">
                    <h2 class="font-serif text-3xl text-stone-900 mb-12 italic">Order Summary</h2>
                    
                    <div class="space-y-6 mb-12">
                        <div class="flex justify-between items-center">
                            <span class="text-[11px] uppercase tracking-[0.3em] text-stone-400 font-bold">Subtotal</span>
                            <span class="text-stone-900 font-medium">{{ number_format($total, 2) }} MAD</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-[11px] uppercase tracking-[0.3em] text-stone-400 font-bold">Shipping</span>
                            <span class="text-[10px] uppercase tracking-widest text-emerald-600 font-bold italic">Complimentary</span>
                        </div>
                        <div class="h-px bg-stone-200 w-full"></div>
                        <div class="flex justify-between items-end py-2">
                            <div>
                                <span class="font-serif text-2xl text-stone-900">Estimated Total</span>
                                <p class="text-[9px] uppercase tracking-widest text-stone-400 mt-1 font-bold">Taxes & VAT included</p>
                            </div>
                            <span class="text-4xl font-light tracking-tighter text-stone-900">{{ number_format($total, 2) }} MAD</span>
                        </div>
                    </div>

                    <a href="{{ route('checkout.index') }}" class="relative group block w-full bg-stone-900 text-white text-center py-6 rounded-full overflow-hidden transition-all duration-500 hover:shadow-[0_20px_40px_rgba(0,0,0,0.1)]">
                        <span class="relative z-10 text-[11px] uppercase tracking-[0.4em] font-bold">Proceed to Checkout</span>
                        <div class="absolute inset-0 bg-stone-800 translate-y-full group-hover:translate-y-0 transition-transform duration-500"></div>
                    </a>



                    <div class="mt-12 grid grid-cols-2 gap-8 border-t border-stone-200 pt-10">
                        <div class="flex flex-col gap-2">
                            <p class="text-[9px] uppercase tracking-widest text-stone-900 font-bold">Secure Payment</p>
                            <p class="text-[10px] text-stone-400 leading-relaxed font-light">Encrypted checkout by Stripe.</p>
                        </div>
                        <div class="flex flex-col gap-2">
                            <p class="text-[9px] uppercase tracking-widest text-stone-900 font-bold">Bespoke Delivery</p>
                            <p class="text-[10px] text-stone-400 leading-relaxed font-light">White-glove worldwide shipping.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="flex flex-col items-center justify-center py-48 text-center">
            <div class="w-24 h-24 bg-stone-50 rounded-full flex items-center justify-center mb-10">
                <svg class="w-8 h-8 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
            </div>
            <h2 class="text-4xl font-serif italic text-stone-300 mb-8">Your bag is currently empty</h2>
            <p class="text-stone-400 font-light max-w-xs mb-12 leading-relaxed">Discover our new Collection Privée and find the masterpiece designed for you.</p>
            <a href="{{ route('shop.index') }}" class="px-12 py-5 border border-stone-900 text-stone-900 text-[10px] uppercase tracking-[0.4em] font-bold hover:bg-stone-900 hover:text-white transition-all duration-700 rounded-full">
                Begin Exploring
            </a>
        </div>
        @endif
    </div>
</div>

<script>
    function updateQty(btn, id, change) {
        let input = btn.parentElement.querySelector('input');
        let newQty = parseInt(input.value) + change;
        if(newQty < 1) return;
        
        // Visual feedback
        const row = btn.closest('.group');
        row.style.filter = 'blur(2px)';
        row.style.opacity = '0.5';
        
        // Using a smooth redirect
        window.location.href = "{{ route('cart.update') }}?id=" + id + "&quantity=" + newQty;
    }
</script>
@endsection