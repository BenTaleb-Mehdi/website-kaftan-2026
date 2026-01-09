@extends('layouts.app')

@section('content')
@php
    $waMessage = '';
    $waTotal = 0;
    if(session('cart')) {
        $waMessage = "Hello, I'd like to confirm my order:\n\n";
        foreach(session('cart') as $details) {
            $amt = $details['price'] * $details['quantity'];
            $waTotal += $amt;
            $waMessage .= "• " . $details['name'] . " (x" . $details['quantity'] . ") - " . number_format($amt, 2) . " MAD\n";
        }
        $waMessage .= "\nTotal Amount: " . number_format($waTotal, 2) . " MAD";
    }
@endphp
<div class="pt-40 pb-24 min-h-screen bg-[#fcfcfc] selection:bg-stone-100">
    <div class="max-w-screen-xl mx-auto px-8 lg:px-16">
        
        <div class="text-center mb-16">
            <h1 class="text-4xl md:text-5xl font-serif font-light text-stone-900 tracking-tight">Finalizing <span class="italic text-stone-400">Order</span></h1>
            <div class="mt-4 flex justify-center items-center gap-3 text-[10px] uppercase tracking-[0.3em] text-stone-400 font-bold">
                <span>Shipping</span>
                <span class="w-8 h-px bg-stone-200"></span>
                <span class="text-stone-900 underline underline-offset-8">Details</span>
                <span class="w-8 h-px bg-stone-200"></span>
                <span>Payment</span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
            
            <div class="lg:col-span-7">
                <form action="#" method="POST" class="space-y-12">
                    @csrf
                    
                    <section>
                        <div class="flex items-center gap-4 mb-8">
                            <span class="text-xs font-serif italic text-stone-400">01</span>
                            <h2 class="text-[11px] uppercase tracking-[0.4em] font-bold text-stone-900">Contact & Delivery</h2>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2 relative">
                                <label class="text-[10px] uppercase tracking-widest text-stone-400 font-bold absolute -top-2 left-4 bg-[#fcfcfc] px-2 z-10">Full Name</label>
                                <input type="text" name="full_name" id="full_name" placeholder="Khalil Hassan" 
                                    class="w-full px-6 py-4 bg-transparent border border-stone-200 rounded-xl focus:border-stone-900 focus:ring-0 transition-all text-sm text-stone-900 placeholder:text-stone-200" required>
                            </div>
                            
                            <div class="md:col-span-2 relative">
                                <label class="text-[10px] uppercase tracking-widest text-stone-400 font-bold absolute -top-2 left-4 bg-[#fcfcfc] px-2 z-10">WhatsApp / Phone Number</label>
                                <input type="tel" name="phone" id="phone" placeholder="+212 600 000 000" 
                                    class="w-full px-6 py-4 bg-transparent border border-stone-200 rounded-xl focus:border-stone-900 focus:ring-0 transition-all text-sm text-stone-900 placeholder:text-stone-200" required>
                            </div>
                            
                            <div class="md:col-span-2 relative">
                                <label class="text-[10px] uppercase tracking-widest text-stone-400 font-bold absolute -top-2 left-4 bg-[#fcfcfc] px-2 z-10">Shipping Residence</label>
                                <textarea name="address" id="address" rows="3" placeholder="Street name, City, Country" 
                                    class="w-full px-6 py-4 bg-transparent border border-stone-200 rounded-xl focus:border-stone-900 focus:ring-0 transition-all text-sm text-stone-900 placeholder:text-stone-200 resize-none" required></textarea>
                            </div>
                        </div>
                    </section>



                    <div class="pt-8">
                        <button type="submit" class="w-full py-6 bg-stone-900 text-white rounded-full text-[11px] uppercase tracking-[0.4em] font-bold hover:bg-stone-800 transition-all duration-500 shadow-xl shadow-stone-200 group">
                            <span class="flex items-center justify-center gap-4">
                                Confirm Order
                                <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </span>
                        </button>

                        @if(session('cart'))
                        @php
                            $waLink = "https://wa.me/+212630829654?text=" . urlencode($waMessage);
                        @endphp

                        <a href="{{ $waLink }}" id="whatsappLink" onclick="updateWhatsAppMessage(event)" target="_blank" class="mt-4 relative group block w-full bg-[#25D366] text-white text-center py-6 rounded-full overflow-hidden transition-all duration-500 hover:shadow-[0_20px_40px_rgba(37,211,102,0.2)] flex items-center justify-center gap-3">
                            <svg class="w-5 h-5 relative z-10" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L0 24l6.335-1.662c1.72.937 3.659 1.432 5.631 1.433h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            <span class="relative z-10 text-[11px] uppercase tracking-[0.4em] font-bold">Confirm via WhatsApp</span>
                            <div class="absolute inset-0 bg-[#20ba5a] translate-y-full group-hover:translate-y-0 transition-transform duration-500"></div>
                        </a>
                        @endif

                    </div>
                </form>
            </div>

            <div class="lg:col-span-5">
                <div class="bg-white rounded-[2rem] p-8 border border-stone-100 shadow-sm sticky top-32">
                    <h3 class="font-serif text-2xl text-stone-900 mb-8 italic">Your Selection</h3>
                    
                    @if(session('cart'))
                    <div class="space-y-6 mb-8 max-h-[400px] overflow-y-auto pr-2 custom-scrollbar">
                        @php $total = 0; @endphp
                        @foreach(session('cart') as $id => $details)
                        @php $total += $details['price'] * $details['quantity']; @endphp
                        <div class="flex gap-6 items-center group">
                            <div class="w-20 h-24 bg-stone-50 rounded-xl overflow-hidden flex-shrink-0">
                                <img src="{{ $details['image_path'] ? asset('storage/' . $details['image_path']) : 'https://images.unsplash.com/photo-1596489399477-8ee6273b06fd' }}" 
                                     class="w-full h-full object-cover grayscale-[20%] group-hover:grayscale-0 transition-all duration-700">
                            </div>
                            <div class="flex-1">
                                <h4 class="text-xs font-bold text-stone-900 uppercase tracking-wider mb-2">{{ $details['name'] }}</h4>
                                
                                <div class="flex items-center">
                                    <div class="flex items-center border border-stone-100 bg-stone-50/50 rounded-full">
                                        <button type="button" class="w-10 h-10 flex items-center justify-center text-stone-400 hover:text-stone-900 transition-all" onclick="updateCheckoutQty(this, {{ $id }}, -1)">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="3" d="M20 12H4"/></svg>
                                        </button>
                                        <input type="text" value="{{ $details['quantity'] }}" class="w-8 text-center border-none text-[11px] font-bold focus:ring-0 p-0 bg-transparent text-stone-900" readonly>
                                        <button type="button" class="w-10 h-10 flex items-center justify-center text-stone-400 hover:text-stone-900 transition-all" onclick="updateCheckoutQty(this, {{ $id }}, 1)">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg>
                                        </button>
                                    </div>
                                </div>

                                <p class="text-xs font-serif text-stone-900 mt-2">{{ number_format($details['price'] * $details['quantity'], 2) }} MAD</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <div class="pt-8 border-t border-stone-50 space-y-4">
                        <div class="flex justify-between text-[11px] uppercase tracking-widest text-stone-400 font-bold">
                            <span>Subtotal</span>
                            <span class="text-stone-900">{{ number_format($total, 2) }} MAD</span>
                        </div>
                        <div class="flex justify-between text-[11px] uppercase tracking-widest text-stone-400 font-bold">
                            <span>Shipping</span>
                            <span class="text-emerald-600 italic">Complimentary</span>
                        </div>
                        <div class="pt-6 mt-2 border-t border-stone-900 flex justify-between items-end">
                            <span class="font-serif text-xl text-stone-900 leading-none">Total</span>
                            <span class="text-3xl font-light tracking-tighter text-stone-900 leading-none">{{ number_format($total, 2) }} MAD</span>
                        </div>
                    </div>
                    @endif

                    <div class="mt-8 bg-stone-50 rounded-2xl p-5 border border-stone-100">
                        <p class="text-[10px] leading-relaxed text-stone-400 italic text-center">
                            Every Kaftan is prepared with individual care. Please allow 7-14 business days for artisan sewing and preparation.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 2px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e7e5e4; border-radius: 10px; }

    input[type="number"]::-webkit-inner-spin-button,
    input[type="number"]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
</style>

<script>
    async function updateWhatsAppMessage(event) {
        event.preventDefault();
        
        const name = document.getElementById('full_name').value;
        const phone = document.getElementById('phone').value;
        const address = document.getElementById('address').value;
        
        if(!name || !phone || !address) {
            alert('Please fill in all details before confirming.');
            return;
        }

        const btn = event.currentTarget;
        const originalText = btn.querySelector('span').innerText;
        btn.querySelector('span').innerText = 'Processing Order...';
        btn.style.pointerEvents = 'none';
        btn.style.opacity = '0.7';

        try {
            const response = await fetch("{{ route('order.store') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    customer_name: name,
                    customer_phone: phone,
                    customer_address: address
                })
            });

            const result = await response.json();

            if (result.success) {
                const baseMsg = `{!! str_replace("\n", "\\n", $waMessage) !!}`;
                const clientInfo = `\n\n--- Client Details ---\nName: ${name}\nPhone: ${phone}\nAddress: ${address}`;
                
                const finalMsg = baseMsg + clientInfo;
                const waUrl = "https://wa.me/+212630829654?text=" + encodeURIComponent(finalMsg);
                
                window.location.href = waUrl;
            } else {
                throw new Error(result.message || 'Failed to save order');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Something went wrong while saving your order. Please try again or contact support.');
            btn.querySelector('span').innerText = originalText;
            btn.style.pointerEvents = 'auto';
            btn.style.opacity = '1';
        }
    }

    function updateCheckoutQty(btn, id, change) {
        let input = btn.parentElement.querySelector('input');
        let newQty = parseInt(input.value) + change;
        if(newQty < 1) return;
        
        const summary = btn.closest('.group');
        summary.style.opacity = '0.5';
        summary.style.filter = 'blur(1px)';
        
        window.location.href = "{{ route('cart.update') }}?id=" + id + "&quantity=" + newQty;
    }
</script>
@endsection