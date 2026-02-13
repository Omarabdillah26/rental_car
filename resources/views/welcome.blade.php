<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'DriveEase') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 text-slate-900 font-sans antialiased overflow-x-hidden selection:bg-brand-500 selection:text-white">

<!-- NAVBAR -->
<header class="fixed w-full z-50 transition-all duration-300 bg-white/80 backdrop-blur-md border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
        <a href="/" class="flex items-center gap-2 group">
            <div class="w-10 h-10 bg-gradient-to-tr from-brand-600 to-brand-400 text-white flex items-center justify-center rounded-xl shadow-lg shadow-brand-500/30 group-hover:scale-105 transition-transform">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                </svg>
            </div>
            <span class="font-display font-bold text-2xl tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-brand-700 to-brand-500">
                DriveEase
            </span>
        </a>

        @if (Route::has('login'))
        <nav class="flex items-center gap-4 text-sm font-medium">
            @auth
                <a href="{{ route('dashboard') }}" class="text-slate-600 hover:text-brand-600 transition-colors">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="hidden md:block text-slate-600 hover:text-brand-600 transition-colors">
                    Sign in
                </a>
                <a href="{{ route('register') }}"
                   class="bg-brand-600 text-white px-5 py-2.5 rounded-full hover:bg-brand-700 active:scale-95 transition-all shadow-md shadow-brand-500/20">
                    Get Started
                </a>
            @endauth
        </nav>
        @endif
    </div>
</header>

<!-- HERO -->
<section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
    <!-- Background Elements -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-[800px] bg-gradient-to-b from-brand-50 to-transparent -z-10 pointer-events-none"></div>
    <div class="absolute -top-20 right-0 w-[600px] h-[600px] bg-brand-200/40 rounded-full blur-3xl -z-10 animate-pulse"></div>
    <div class="absolute top-40 -left-20 w-[400px] h-[400px] bg-accent-200/40 rounded-full blur-3xl -z-10"></div>

    <div class="max-w-7xl mx-auto px-6 text-center transform transition-all duration-700 hover:scale-[1.01]">
        <div class="inline-flex items-center gap-2 bg-brand-50 border border-brand-100 text-brand-700 px-4 py-1.5 rounded-full text-sm font-semibold mb-8 shadow-sm">
            <span class="flex h-2 w-2 rounded-full bg-brand-500 relative">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-400 opacity-75"></span>
            </span>
            New Summer Fleet Available
        </div>

        <h1 class="font-display text-5xl md:text-7xl font-bold leading-[1.1] mb-6 tracking-tight text-slate-900">
            Premium Car Rental <br>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-600 to-accent-500">
                Reimagined for You.
            </span>
        </h1>

        <p class="text-lg md:text-xl text-slate-600 max-w-2xl mx-auto mb-10 leading-relaxed">
            Experience the freedom of the open road with our curated collection of diverse vehicles.
            Transparent pricing, instant booking, and zero hassle.
        </p>

        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="{{ route('register') }}"
               class="bg-brand-600 text-white px-8 py-4 rounded-2xl text-lg font-semibold hover:bg-brand-700 hover:shadow-xl hover:shadow-brand-500/20 active:scale-95 transition-all">
                Browse Fleet
            </a>
            <a href="{{ route('login') }}"
               class="bg-white text-slate-700 border border-slate-200 px-8 py-4 rounded-2xl text-lg font-semibold hover:bg-slate-50 hover:border-slate-300 transition-all">
                Existing User?
            </a>
        </div>
        
        <!-- Dashboard Preview/Image Placeholder -->
        <div class="mt-20 relative mx-auto max-w-5xl">
            <div class="bg-white p-2 rounded-3xl shadow-2xl border border-slate-200/60 backdrop-blur-xl">
                 <div class="aspect-video bg-slate-100 rounded-2xl overflow-hidden relative group">
                    <!-- Placeholder UI for users who haven't generated an image yet -->
                    <div class="absolute inset-0 flex items-center justify-center text-slate-400 bg-slate-50">
                        <svg class="w-16 h-16 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <!-- You might replace this with an actual screenshot or car image -->
                    <img src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&q=80&w=1920" 
                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" 
                         alt="Car Rental Dashboard Preview">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/40 to-transparent"></div>
                    <div class="absolute bottom-6 left-6 text-white text-left">
                        <p class="font-bold text-2xl">Tesla Model 3</p>
                        <p class="text-sm opacity-90">$120 / day</p>
                    </div>
                </div>
            </div>
            <!-- Decorative blobs behind image -->
            <div class="absolute -z-10 top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[110%] h-[110%] bg-gradient-to-r from-brand-500/20 to-accent-500/20 blur-3xl rounded-[3rem]"></div>
        </div>
    </div>
</section>

<!-- FEATURES -->
<section class="py-24 bg-white relative">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="font-display text-4xl font-bold text-slate-900 mb-4">Why Choose DriveEase?</h2>
            <p class="text-slate-500 max-w-2xl mx-auto text-lg">We prioritize your comfort and time with our seamless rental process.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="p-8 rounded-3xl bg-slate-50 border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                <div class="w-14 h-14 bg-brand-100 text-brand-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-display font-bold text-slate-900 mb-3">Lightning Fast Booking</h3>
                <p class="text-slate-500 leading-relaxed">
                    Book your dream car in under 2 minutes with our streamlined digital process. No paperwork, no queues.
                </p>
            </div>

            <!-- Feature 2 -->
            <div class="p-8 rounded-3xl bg-slate-50 border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                <div class="w-14 h-14 bg-accent-100 text-accent-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-display font-bold text-slate-900 mb-3">Certified Quality</h3>
                <p class="text-slate-500 leading-relaxed">
                    Every vehicle undergoes a rigorous 150-point safety check before every trip. Drive with absolute confidence.
                </p>
            </div>

            <!-- Feature 3 -->
            <div class="p-8 rounded-3xl bg-slate-50 border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                <div class="w-14 h-14 bg-indigo-100 text-indigo-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-display font-bold text-slate-900 mb-3">24/7 Roadside Support</h3>
                <p class="text-slate-500 leading-relaxed">
                    Our dedicated support team is just a tap away, ensuring you're never left stranded, day or night.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-24 relative overflow-hidden">
    <div class="absolute inset-0 bg-slate-900 -z-20"></div>
    <div class="absolute inset-0 bg-gradient-to-br from-brand-900 to-slate-900 opacity-90 -z-10"></div>
    <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-brand-500/10 rounded-full blur-3xl -z-10"></div>
    
    <div class="max-w-4xl mx-auto px-6 text-center text-white">
        <h3 class="font-display text-4xl md:text-5xl font-bold mb-6">
            Ready to hit the road?
        </h3>
        <p class="text-slate-300 text-lg mb-10 max-w-xl mx-auto">
            Join thousands of satisfied drivers who choose DriveEase for their daily commutes and weekend getaways.
        </p>
        <a href="{{ route('register') }}"
           class="inline-block bg-white text-brand-600 px-10 py-4 rounded-xl font-bold text-lg hover:bg-brand-50 hover:scale-105 transition-all shadow-2xl shadow-brand-900/50">
            Create Free Account
        </a>
    </div>
</section>

<!-- FOOTER -->
<footer class="bg-slate-50 border-t border-slate-200 py-12">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-brand-600 text-white flex items-center justify-center rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <span class="font-display font-bold text-xl text-slate-800">DriveEase</span>
            </div>
            
            <div class="text-slate-500 text-sm">
                &copy; {{ date('Y') }} DriveEase Inc. All rights reserved.
            </div>
            
            <div class="flex gap-6">
                <a href="#" class="text-slate-400 hover:text-brand-600 transition-colors">
                    <span class="sr-only">Twitter</span>
                    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84" /></svg>
                </a>
                <a href="#" class="text-slate-400 hover:text-brand-600 transition-colors">
                    <span class="sr-only">GitHub</span>
                    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clip-rule="evenodd" /></svg>
                </a>
            </div>
        </div>
    </div>
</footer>

</body>
</html>
