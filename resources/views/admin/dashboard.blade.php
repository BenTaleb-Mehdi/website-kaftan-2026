@extends('admin.layout')

@section('title', 'Dashboard Overview')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
    <div class="group bg-white p-8 rounded-[2.5rem] shadow-sm border border-stone-100 hover:shadow-xl hover:shadow-stone-200/50 transition-all duration-500 relative overflow-hidden">
        <div class="absolute -right-4 -top-4 w-32 h-32 bg-stone-50 rounded-full group-hover:scale-150 transition-transform duration-700 opacity-50"></div>
        
        <div class="relative z-10">
            <div class="flex items-center justify-between mb-6">
                <div class="w-12 h-12 bg-stone-900 rounded-2xl flex items-center justify-center text-white shadow-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                </div>
            </div>
            <h3 class="text-[11px] font-bold text-stone-400 uppercase tracking-[0.2em] mb-1">Total Orders</h3>
            <p class="text-5xl font-serif font-bold text-stone-900 leading-none">{{ $totalOrders }}</p>
            <p class="mt-4 text-xs text-stone-400 font-medium italic">Woven items ready for delivery</p>
        </div>
    </div>

    <div class="group bg-stone-900 p-8 rounded-[2.5rem] shadow-2xl shadow-stone-900/20 hover:-translate-y-1 transition-all duration-500 relative overflow-hidden">
        <div class="absolute right-0 bottom-0 w-48 h-48 bg-white/5 rounded-full -mr-10 -mb-10 blur-3xl"></div>
        
        <div class="relative z-10">
            <div class="flex items-center justify-between mb-6">
                <div class="w-12 h-12 bg-white/10 border border-white/20 rounded-2xl flex items-center justify-center text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <span class="text-[10px] font-bold text-stone-300 bg-white/10 px-3 py-1 rounded-full uppercase tracking-wider">Net Profit</span>
            </div>
            <h3 class="text-[11px] font-bold text-stone-500 uppercase tracking-[0.2em] mb-1 text-stone-400">Total Revenue</h3>
            <p class="text-5xl font-serif font-bold text-white leading-none">{{ number_format($revenue, 0) }} MAD</p>
            <div class="mt-6 h-1 w-full bg-white/10 rounded-full overflow-hidden">
                <div class="bg-white h-full w-[70%]"></div>
            </div>
        </div>
    </div>

    <div class="group bg-white p-8 rounded-[2.5rem] shadow-sm border border-stone-100 hover:shadow-xl transition-all duration-500 relative">
        <div class="flex items-center justify-between mb-6">
            <div class="w-12 h-12 bg-stone-100 rounded-2xl flex items-center justify-center text-stone-900">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
        <h3 class="text-[11px] font-bold text-stone-400 uppercase tracking-[0.2em] mb-1">In Production</h3>
        <p class="text-5xl font-serif font-bold text-stone-900 leading-none">{{ $pendingSewing }}</p>
        <p class="mt-4 text-xs text-stone-400 font-medium">Items currently at the Atelier</p>
    </div>
</div>

<div class="bg-white rounded-[2.5rem] p-4 shadow-sm border border-stone-100 overflow-hidden">
    <div class="p-6 flex justify-between items-center border-b border-stone-50 mb-4">
        <div>
            <h3 class="text-xl font-serif font-bold text-stone-900">Recent Commissions</h3>
            <p class="text-xs text-stone-400 font-medium mt-1">Real-time order flow from your boutique</p>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="px-6 py-2.5 rounded-xl border border-stone-200 text-[10px] font-bold uppercase tracking-widest text-stone-600 hover:bg-stone-900 hover:text-white hover:border-stone-900 transition-all">
            View Logistics
        </a>
    </div>
    
    <div class="overflow-x-auto px-4 pb-4">
        <table class="w-full text-left border-separate border-spacing-y-3">
            <thead>
                <tr class="text-stone-400 text-[10px] uppercase tracking-[0.2em] font-bold">
                    <th class="px-6 py-4">Client</th>
                    <th class="px-6 py-4">Design Status</th>
                    <th class="px-6 py-4">Reference</th>
                    <th class="px-6 py-4 text-right">Placement</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                <tr class="group transition-all duration-300">
                    <td class="px-6 py-5 bg-stone-50 rounded-l-2xl group-hover:bg-stone-100 transition-colors">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-white shadow-sm flex items-center justify-center text-xs font-bold text-stone-400 border border-stone-100">
                                {{ substr($order->customer_name, 0, 1) }}
                            </div>
                            <div>
                                <p class="text-sm font-bold text-stone-900">{{ $order->customer_name }}</p>
                                <p class="text-[10px] text-stone-400 font-medium uppercase tracking-tighter">Premium Client</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-5 bg-stone-50 group-hover:bg-stone-100 transition-colors">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-[9px] font-bold uppercase tracking-widest
                            {{ $order->status == 'pending' ? 'bg-stone-200 text-stone-600' : '' }}
                            {{ $order->status == 'sewing' ? 'bg-stone-900 text-stone-100' : '' }}
                            {{ $order->status == 'shipped' ? 'bg-emerald-100 text-emerald-700' : '' }}
                        ">
                            <span class="w-1 h-1 rounded-full bg-current"></span>
                            {{ $order->status }}
                        </span>
                    </td>
                    <td class="px-6 py-5 bg-stone-50 group-hover:bg-stone-100 transition-colors">
                        <span class="text-xs font-mono font-medium text-stone-500">#KFT-{{ $order->id }}</span>
                    </td>
                    <td class="px-6 py-5 bg-stone-50 rounded-r-2xl text-right group-hover:bg-stone-100 transition-colors">
                        <p class="text-xs font-medium text-stone-900">{{ $order->created_at->format('M d, Y') }}</p>
                        <p class="text-[10px] text-stone-400 uppercase tracking-tighter">{{ $order->created_at->diffForHumans() }}</p>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-20 text-center">
                        <div class="flex flex-col items-center opacity-30">
                            <svg class="w-12 h-12 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                            <p class="text-sm font-serif italic">The boutique is quiet today...</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection