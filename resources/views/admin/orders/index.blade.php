@extends('admin.layout')

@section('title', 'Orders Management')

@section('content')
<div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
    <table class="w-full text-left text-sm text-slate-600">
        <thead class="bg-slate-50 border-b border-slate-100 font-medium uppercase tracking-wider text-xs">
            <tr>
                <th class="px-6 py-4">Order ID</th>
                <th class="px-6 py-4">Customer</th>
                <th class="px-6 py-4">Phone Number</th>
                <th class="px-6 py-4">Status</th>
                <th class="px-6 py-4">Total</th>
                <th class="px-6 py-4 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-50">
            @forelse($orders as $order)
            <tr class="hover:bg-slate-50/50 transition-colors">
                <td class="px-6 py-4 font-medium text-slate-800">#{{ $order->id }}</td>
                <td class="px-6 py-4">
                    <span class="font-medium text-slate-800">{{ $order->customer_name }}</span>
                </td>
                <td class="px-6 py-4 text-slate-500 font-medium">{{ $order->customer_phone }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 rounded-full text-xs font-medium 
                        {{ $order->status == 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                        {{ $order->status == 'sewing' ? 'bg-blue-100 text-blue-700' : '' }}
                        {{ $order->status == 'shipped' ? 'bg-green-100 text-green-700' : '' }}
                    ">
                        {{ ucfirst($order->status) }}
                    </span>
                </td>
                <td class="px-6 py-4 font-playfair">{{ number_format($order->total_price, 2) }} MAD</td>
                <td class="px-6 py-4 text-right">
                    <a href="{{ route('admin.orders.show', $order) }}" class="text-terracotta hover:text-terracotta/80 font-medium text-xs">View Details</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                    No orders yet.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
