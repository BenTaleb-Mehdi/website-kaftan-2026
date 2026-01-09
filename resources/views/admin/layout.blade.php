<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kaftan Admin | Luxury Management</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
        .glass { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.3); }
        .sidebar-gradient { background: linear-gradient(180deg, #1e1b18 0%, #0c0a09 100%); }
    </style>
</head>
<body class="bg-white text-stone-900 antialiased">
    <div class="min-h-screen flex">
        
        <aside class="w-72 sidebar-gradient text-white min-h-screen fixed left-0 top-0 bottom-0 z-50 flex flex-col shadow-2xl">
            <div class="px-8 py-10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-stone-100 rounded-xl flex items-center justify-center shadow-lg">
                        <span class="text-stone-900 font-serif font-bold text-xl">K</span>
                    </div>
                    <div>
                        <h1 class="font-serif text-xl font-bold tracking-tight">KAFTAN<span class="text-stone-400 italic">Admin</span></h1>
                        <div class="h-0.5 w-full bg-stone-700 mt-1 rounded-full overflow-hidden">
                            <div class="bg-stone-400 h-full w-1/3"></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <nav class="flex-1 px-6 space-y-1">
                <p class="px-4 text-[10px] uppercase tracking-[0.3em] text-stone-500 font-bold mb-4">Main Menu</p>
                
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center gap-4 px-4 py-3.5 rounded-xl text-sm transition-all duration-300 group {{ request()->routeIs('admin.dashboard') ? 'bg-stone-100 text-stone-900 shadow-xl' : 'text-stone-400 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-5 h-5 {{ request()->routeIs('admin.dashboard') ? 'text-stone-900' : 'text-stone-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <span class="font-medium">Dashboard</span>
                </a>
                
                <a href="{{ route('admin.products.index') }}" 
                   class="flex items-center gap-4 px-4 py-3.5 rounded-xl text-sm transition-all duration-300 group {{ request()->routeIs('admin.products.*') ? 'bg-stone-100 text-stone-900 shadow-xl' : 'text-stone-400 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    <span class="font-medium">Product Gallery</span>
                </a>

                <a href="{{ route('admin.categories.index') }}" 
                   class="flex items-center gap-4 px-4 py-3.5 rounded-xl text-sm transition-all duration-300 group {{ request()->routeIs('admin.categories.*') ? 'bg-stone-100 text-stone-900 shadow-xl' : 'text-stone-400 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-5 h-5 {{ request()->routeIs('admin.categories.*') ? 'text-stone-900' : 'text-stone-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                    <span class="font-medium">Categories</span>
                </a>
                
                <a href="{{ route('admin.orders.index') }}" 
                   class="flex items-center gap-4 px-4 py-3.5 rounded-xl text-sm transition-all duration-300 group {{ request()->routeIs('admin.orders.*') ? 'bg-stone-100 text-stone-900 shadow-xl' : 'text-stone-400 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    <span class="font-medium">Sales Orders</span>
                </a>
            </nav>
            
            <div class="p-6">
                <div class="bg-white/5 border border-white/10 rounded-2xl p-4 flex items-center gap-3">
                    <div class="overflow-hidden">
                        <p class="text-sm font-bold text-white truncate">BOUANANI COUTURE</p>
                        <p class="text-[10px] text-stone-500 uppercase tracking-widest">Main Artisan</p>
                    </div>
                </div>
            </div>
        </aside>

        <main class="flex-1 ml-72 min-h-screen">
            <header class="sticky top-0 z-40 px-10 py-6 glass flex justify-between items-center border-b border-stone-200">
                <div class="flex items-center gap-4">
                    <div class="h-8 w-1 bg-stone-900 rounded-full"></div>
                    <h2 class="text-xl font-serif font-bold text-stone-800">@yield('title', 'Overview')</h2>
                </div>
                
           
            </header>

            <div class="p-10">
                @if($errors->any())
                    <div class="mb-8 p-4 rounded-2xl bg-red-50 text-red-700 border border-red-100 shadow-sm">
                        <ul class="list-disc list-inside text-sm font-medium">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('success'))
                    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" 
                         class="mb-8 p-4 rounded-2xl bg-emerald-50 text-emerald-700 border border-emerald-100 flex items-center justify-between shadow-sm">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            <span class="text-sm font-medium">{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                <div class="bg-white rounded-[2.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.04)] border border-stone-100 overflow-hidden min-h-[60vh]">
                    <div class="p-8">
                        @yield('content')
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>