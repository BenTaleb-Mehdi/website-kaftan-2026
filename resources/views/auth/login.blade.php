<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inloggen | Maison Kaftan Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
</head>
<body class="bg-stone-50 min-h-screen flex items-center justify-center font-sans antialiased text-stone-900">

    <div class="w-full max-w-sm bg-white p-8 rounded-2xl shadow-xl border border-stone-100">
        <div class="text-center mb-8">
            <h1 class="font-serif text-2xl font-bold mb-2">Maison Kaftan2</h1>
            <p class="text-xs text-stone-400 uppercase tracking-widest font-bold">Member Sign In</p>
        </div>

        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 text-red-800 text-sm rounded-xl border border-red-100">
                 <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.authenticate') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-xs font-bold text-stone-500 uppercase tracking-wider mb-2">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full px-4 py-3 bg-stone-50 border border-stone-200 rounded-xl focus:outline-none focus:border-stone-900 focus:ring-1 focus:ring-stone-900 transition-all text-sm">
            </div>

            <div>
                 <label class="block text-xs font-bold text-stone-500 uppercase tracking-wider mb-2">Password</label>
                <input type="password" name="password" required
                    class="w-full px-4 py-3 bg-stone-50 border border-stone-200 rounded-xl focus:outline-none focus:border-stone-900 focus:ring-1 focus:ring-stone-900 transition-all text-sm">
            </div>

            <button type="submit" 
                class="w-full py-4 bg-stone-900 text-white rounded-xl text-xs font-bold uppercase tracking-widest hover:bg-stone-800 transition-all shadow-lg shadow-stone-200">
                Sign In
            </button>
        </form>
        
        <div class="mt-8 text-center space-y-3">
             <a href="{{ route('register') }}" class="block text-xs font-bold text-stone-900 uppercase tracking-wider hover:text-terracotta transition-colors">Create an Account</a>
            <a href="/" class="block text-xs text-stone-400 hover:text-stone-900 transition-colors">Return to Boutique</a>
        </div>
    </div>

</body>
</html>
