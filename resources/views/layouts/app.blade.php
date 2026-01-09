<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BOUANANI COUTURE - Luxury Moroccan Fashion</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#fcfcfc] font-sans antialiased text-stone-900 selection:bg-terracotta/20">
    
    <!-- Navbar -->
    <nav class="fixed w-full z-50 transition-all duration-500 ease-in-out" 
         x-data="{ scrolled: false, mobileMenuOpen: false }" 
         :class="{ 'bg-white/90 backdrop-blur-md shadow-sm border-b border-stone-100/50 py-3': scrolled, 'bg-transparent py-6': !scrolled }"
         @scroll.window="scrolled = (window.pageYOffset > 20)">
        
        <div class="max-w-screen-2xl mx-auto px-8 lg:px-16 flex justify-between items-center">
            
            <!-- Left: Desktop Links -->
            <div class="hidden md:flex flex-1 items-center gap-8 text-[10px] font-bold uppercase tracking-[0.2em] transition-colors"
                 :class="{ 'text-stone-900': scrolled, 'text-stone-900': !scrolled && window.location.pathname !== '/', 'text-white': !scrolled && window.location.pathname === '/' }">
                <a href="/" class="hover:text-terracotta transition-colors">Home</a>
                <a href="{{ route('shop.index') }}" class="hover:text-terracotta relative group">
                    Shop
                    <span class="absolute -bottom-2 left-0 w-0 h-px bg-terracotta transition-all group-hover:w-full"></span>
                </a>
            </div>

            <!-- Mobile Menu Toggle -->
            <div class="md:hidden flex-1 flex items-center">
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="p-2 -ml-2 hover:bg-black/5 rounded-full transition-colors"
                        :class="{ 'text-stone-900': scrolled || mobileMenuOpen, 'text-stone-900': !scrolled && !mobileMenuOpen && window.location.pathname !== '/', 'text-white': !scrolled && !mobileMenuOpen && window.location.pathname === '/' }">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
            </div>

            <!-- Center: Logo -->
            <div class="flex-1 flex justify-center">
                <a href="/" class="text-3xl font-serif font-bold tracking-widest transition-colors"
                   :class="{ 'text-stone-900': scrolled, 'text-stone-900': !scrolled && window.location.pathname !== '/', 'text-white': !scrolled && window.location.pathname === '/' }">
                    BOUANANI<span class="text-terracotta">.</span>COUTURE
                </a>
            </div>

            <!-- Right: Account & Cart -->
            <div class="flex-1 flex justify-end items-center gap-6">
                <!-- Auth Links -->
                <div class="hidden md:flex items-center gap-6 text-[10px] font-bold uppercase tracking-[0.2em] transition-colors"
                     :class="{ 'text-stone-900': scrolled, 'text-stone-900': !scrolled && window.location.pathname !== '/', 'text-white': !scrolled && window.location.pathname === '/' }">
                    @auth
                        <span class="text-terracotta border-b border-terracotta/20 pb-0.5">Hello, {{ Auth::user()->name }}</span>
                        
                        @if(Auth::user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" class="hover:text-terracotta transition-colors">Admin</a>
                        @endif
                        
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="hover:text-terracotta transition-colors uppercase tracking-[0.2em]">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-terracotta transition-colors">Login</a>
                        <a href="{{ route('register') }}" class="px-5 py-2.5 bg-stone-900 text-white rounded-full hover:bg-terracotta transition-colors shadow-lg shadow-stone-900/10">Join</a>
                    @endauth
                </div>

                <!-- Cart -->
                <a href="{{ route('cart.index') }}" class="relative group transition-colors flex items-center gap-2"
                   :class="{ 'text-stone-900': scrolled, 'text-stone-900': !scrolled && window.location.pathname !== '/', 'text-white': !scrolled && window.location.pathname === '/' }">
                    <div class="relative">
                        <svg class="w-6 h-6 hover:text-terracotta transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        @if(count(session('cart', [])) > 0)
                        <span class="absolute -top-1 -right-1 w-3 h-3 bg-terracotta rounded-full border-2 border-white"></span>
                        @endif
                    </div>
                </a>
            </div>
        </div>

        <!-- Mobile Menu Overlay -->
        <div x-show="mobileMenuOpen" x-cloak class="fixed inset-0 z-[60] md:hidden">
            <!-- Backdrop -->
            <div x-show="mobileMenuOpen" 
                 x-transition:enter="transition ease-out duration-500"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-500"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="mobileMenuOpen = false"
                 class="absolute inset-0 bg-stone-900/40 backdrop-blur-sm"></div>

            <!-- Panel -->
            <div x-show="mobileMenuOpen" 
                 x-transition:enter="transition ease-out duration-500"
                 x-transition:enter-start="translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transition ease-in duration-500"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="translate-x-full"
                 class="absolute right-0 top-0 bottom-0 w-[85%] max-w-sm bg-white shadow-2xl flex flex-col">
                 
                 <div class="p-8 flex justify-between items-center border-b border-stone-100">
                    <span class="text-[10px] uppercase tracking-[0.4em] font-bold text-stone-400">Navigation</span>
                    <button @click="mobileMenuOpen = false" class="p-2 -mr-2 text-stone-400 hover:text-stone-900 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                 </div>
                 
                 <div class="flex-1 overflow-y-auto p-10 space-y-12">
                    <div class="flex flex-col gap-8">
                        <a href="/" class="group flex items-baseline gap-4" @click="mobileMenuOpen = false">
                            <span class="text-xs font-serif italic text-stone-300 group-hover:text-terracotta transition-colors">01</span>
                            <span class="text-4xl font-serif text-stone-900 group-hover:text-terracotta transition-colors">Home</span>
                        </a>
                        <a href="{{ route('shop.index') }}" class="group flex items-baseline gap-4" @click="mobileMenuOpen = false">
                            <span class="text-xs font-serif italic text-stone-300 group-hover:text-terracotta transition-colors">02</span>
                            <span class="text-4xl font-serif text-stone-900 group-hover:text-terracotta transition-colors">Collection</span>
                        </a>
                    </div>

                    <div class="h-px bg-stone-100 w-full"></div>

                    <div class="flex flex-col gap-6">
                        @auth
                            <div class="text-[10px] uppercase tracking-[0.4em] font-bold text-stone-400 mb-2">Member Space</div>
                            <div class="text-lg font-serif">Welcome back, <br><span class="text-terracotta">{{ Auth::user()->name }}</span></div>
                            
                            @if(Auth::user()->is_admin)
                                <a href="{{ route('admin.dashboard') }}" class="text-stone-900 hover:text-terracotta transition-colors flex items-center gap-3">
                                    <span class="w-1.5 h-1.5 bg-terracotta rounded-full"></span>
                                    Management Console
                                </a>
                            @endif

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="text-stone-400 hover:text-stone-900 transition-colors uppercase tracking-[0.2em] text-[10px] font-bold">Sign Out</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="text-2xl font-serif text-stone-900 hover:text-terracotta transition-colors">Login</a>
                            <a href="{{ route('register') }}" class="text-sm uppercase tracking-[0.2em] font-bold text-terracotta border-b border-terracotta/20 pb-1 w-fit">Create Account</a>
                        @endauth
                    </div>
                 </div>

                 <div class="p-10 bg-stone-50 border-t border-stone-100">
                    <p class="text-[9px] uppercase tracking-[0.3em] text-stone-400 font-bold mb-4">Contact Atelier</p>
                    <a href="tel:+212600000000" class="text-sm font-light text-stone-900 block mb-2">+212 600 000 000</a>
                    <a href="mailto:hello@maisonkaftan.com" class="text-sm font-light text-stone-900 block italic">hello@maisonkaftan.com</a>
                 </div>
            </div>
        </div>
    </nav>

    <main>
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <footer class="bg-stone-900 text-white pt-24 pb-12">
        <div class="max-w-screen-2xl mx-auto px-8 lg:px-16">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-16 mb-20">
                
                <div class="md:col-span-5">
                    <h3 class="font-serif text-3xl font-light mb-8 tracking-tight">
                        Maison <span class="italic text-stone-400">Kaftan</span>
                    </h3>
                    <p class="text-stone-400 text-lg font-light leading-relaxed max-w-sm mb-10">
                        Preserving the ancestral art of Moroccan Haute Couture with a modern vision. Handcrafted by master artisans in our Tanger atelier.
                    </p>
                </div>

                <div class="md:col-span-2">
                    <h4 class="text-[11px] uppercase tracking-[0.4em] font-bold mb-10 text-stone-500">Navigation</h4>
                    <ul class="space-y-5">
                        <li><a href="#" class="text-sm font-light text-stone-300 hover:text-white transition-all underline-offset-4 hover:underline">Collection</a></li>
                        <li><a href="#" class="text-sm font-light text-stone-300 hover:text-white transition-all underline-offset-4 hover:underline">The Atelier</a></li>
                        <li><a href="#" class="text-sm font-light text-stone-300 hover:text-white transition-all underline-offset-4 hover:underline">Heritage</a></li>
                    </ul>
                </div>

                <div class="md:col-span-2">
                    <h4 class="text-[11px] uppercase tracking-[0.4em] font-bold mb-10 text-stone-500">Boutique</h4>
                    <ul class="space-y-5 text-sm font-light text-stone-300">
                        <li>hello@maisonkaftan.com</li>
                        <li>Tanger, Morocco</li>
                        <li>+212 600 000 000</li>
                    </ul>
                </div>

                <div class="md:col-span-3">
                    <h4 class="text-[11px] uppercase tracking-[0.4em] font-bold mb-10 text-stone-500">The Inner Circle</h4>
                    <p class="text-xs text-stone-400 font-light mb-6">Receive early access to private exhibitions.</p>
                    <form class="relative group">
                        <input type="email" placeholder="Email Address" 
                               class="w-full bg-transparent border-b border-stone-700 py-3 text-sm focus:outline-none focus:border-white transition-colors duration-500">
                    </form>
                </div>
            </div>

            <div class="pt-12 border-t border-stone-800 flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="text-[10px] uppercase tracking-[0.2em] text-stone-600 font-bold">
                    &copy; 2026 BOUANANI COUTURE
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
