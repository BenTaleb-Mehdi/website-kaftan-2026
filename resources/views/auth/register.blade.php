<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | Maison Kaftan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
</head>
<body class="bg-[#fcfcfc] min-h-screen flex items-center justify-center font-sans antialiased text-stone-900 overflow-hidden relative">

    <!-- Decorative elements -->
    <div class="absolute top-0 left-0 w-full h-full z-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-[20%] -left-[10%] w-[50%] h-[50%] bg-stone-100/50 rounded-full blur-[100px]"></div>
        <div class="absolute top-[40%] right-[10%] w-[30%] h-[30%] bg-terracotta/5 rounded-full blur-[80px]"></div>
    </div>

    <div class="w-full max-w-md bg-white p-10 rounded-[2.5rem] shadow-2xl shadow-stone-200/50 border border-stone-50 relative z-10">
        <div class="text-center mb-10">
            <h1 class="font-serif text-3xl font-light mb-2">Join the Maison</h1>
            <p class="text-[10px] text-stone-400 uppercase tracking-[0.3em] font-bold">Create your personal account</p>
        </div>

        @if($errors->any())
            <div class="mb-8 p-4 bg-red-50 text-red-800 text-xs font-medium rounded-xl border border-red-100">
                 <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-[10px] font-bold text-stone-400 uppercase tracking-widest mb-2 pl-4">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required autofocus
                    class="w-full px-6 py-4 bg-stone-50 border-none rounded-2xl focus:ring-1 focus:ring-stone-900 transition-all text-sm font-medium placeholder:text-stone-300"
                    placeholder="e.g. Laila Benali">
            </div>

            <div>
                <label class="block text-[10px] font-bold text-stone-400 uppercase tracking-widest mb-2 pl-4">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full px-6 py-4 bg-stone-50 border-none rounded-2xl focus:ring-1 focus:ring-stone-900 transition-all text-sm font-medium placeholder:text-stone-300"
                    placeholder="name@example.com">
            </div>

            <div>
                 <label class="block text-[10px] font-bold text-stone-400 uppercase tracking-widest mb-2 pl-4">Password</label>
                <input type="password" name="password" required
                    class="w-full px-6 py-4 bg-stone-50 border-none rounded-2xl focus:ring-1 focus:ring-stone-900 transition-all text-sm font-medium placeholder:text-stone-300"
                    placeholder="••••••••">
            </div>
            
            <div>
                 <label class="block text-[10px] font-bold text-stone-400 uppercase tracking-widest mb-2 pl-4">Confirm Password</label>
                <input type="password" name="password_confirmation" required
                    class="w-full px-6 py-4 bg-stone-50 border-none rounded-2xl focus:ring-1 focus:ring-stone-900 transition-all text-sm font-medium placeholder:text-stone-300"
                    placeholder="••••••••">
            </div>

            <button type="submit" 
                class="w-full py-5 bg-stone-900 text-white rounded-2xl text-[10px] font-bold uppercase tracking-[0.3em] hover:bg-stone-800 transition-all shadow-xl shadow-stone-200 mt-4 group">
                <span class="group-hover:tracking-[0.4em] transition-all duration-500">Create Account</span>
            </button>
        </form>
        
        <div class="mt-10 pt-8 border-t border-stone-50 text-center">
            <p class="text-xs text-stone-400 mb-2">Already a member?</p>
            <a href="{{ route('login') }}" class="text-xs font-bold text-stone-900 uppercase tracking-wider hover:text-terracotta transition-colors border-b border-stone-200 pb-1">Sign In to your account</a>
        </div>
        
        <div class="mt-6 text-center">
             <a href="/" class="text-[10px] text-stone-300 hover:text-stone-500 transition-colors uppercase tracking-widest">Return Home</a>
        </div>
    </div>

</body>
</html>
