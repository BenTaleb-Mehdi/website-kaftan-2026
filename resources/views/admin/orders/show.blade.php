@extends('admin.layout')

@section('title', 'Order #' . $order->id)

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
    <!-- Order Details -->
    <div>
        <h3 class="text-lg font-playfair font-semibold text-slate-800 mb-4">Customer Info</h3>
        <div class="bg-slate-50 rounded-2xl p-6 space-y-4 text-sm">
            <div class="flex justify-between border-b border-slate-200 pb-2">
                <span class="text-slate-500">Name</span>
                <span class="font-medium text-slate-800">{{ $order->customer_name }}</span>
            </div>
             <div class="flex justify-between border-b border-slate-200 pb-2">
                <span class="text-slate-500">Phone / WhatsApp</span>
                <span class="font-medium text-slate-800">{{ $order->customer_phone ?? 'N/A' }}</span>
            </div>
             <div class="flex justify-between border-b border-slate-200 pb-2">
                <span class="text-slate-500">Email Reference</span>
                <span class="font-medium text-slate-800">{{ $order->customer_email }}</span>
            </div>
            <div>
                <span class="block text-slate-500 mb-1">Address</span>
                <p class="text-slate-800">{{ $order->customer_address }}</p>
            </div>
        </div>

        <div class="mt-8">
             <h3 class="text-lg font-playfair font-semibold text-slate-800 mb-4">Update Status</h3>
             <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="flex gap-4">
                @csrf
                @method('PATCH')
                <select name="status" class="flex-1 px-4 py-2 border border-slate-200 rounded-xl focus:outline-none focus:border-terracotta bg-white">
                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="sewing" {{ $order->status == 'sewing' ? 'selected' : '' }}>Sewing In Progress</option>
                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                </select>
                <button type="submit" class="bg-slate-800 text-white px-6 py-2 rounded-xl text-sm hover:bg-slate-700 transition-colors">Update</button>
             </form>
        </div>
    </div>

    <!-- Measurements -->
    <div>
        <h3 class="text-lg font-playfair font-semibold text-slate-800 mb-4">Custom Measurements</h3>
        @if($order->measurement)
        <div class="bg-terracotta/5 rounded-2xl p-6 border border-terracotta/10">
            <div class="text-center">
                <span class="block text-xs text-slate-500 uppercase tracking-widest mb-2">Selected Size</span>
                <span class="text-4xl font-playfair font-bold text-terracotta">{{ $order->measurement->size }}</span>
            </div>
            
            @if($order->measurement->notes)
            <div class="mt-8 p-4 bg-white rounded-xl border border-terracotta/10">
                <span class="block text-xs text-slate-500 uppercase tracking-widest mb-1">Tailor Notes</span>
                <p class="text-sm text-slate-800 italic">"{{ $order->measurement->notes }}"</p>
            </div>
            @endif
        </div>
        @else
        <div class="bg-slate-50 rounded-2xl p-12 text-center text-slate-400 border border-dashed border-slate-200">
            Customer has not provided measurements yet.
        </div>
        @endif
    </div>
</div>
@endsection
