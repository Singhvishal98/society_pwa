<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- PWA Manifest & Service Worker Setup -->
        <link rel="manifest" href="/manifest.json">
        <meta name="theme-color" content="#4338ca">
        <link rel="apple-touch-icon" href="/icons/icon-192x192.png">

        <script>
            let deferredPrompt;
            window.addEventListener('beforeinstallprompt', (e) => {
                e.preventDefault();
                deferredPrompt = e;
                const installBtn = document.getElementById('pwa-install-btn');
                if (installBtn) {
                    installBtn.style.display = 'inline-flex';
                    installBtn.addEventListener('click', () => {
                        deferredPrompt.prompt();
                        deferredPrompt.userChoice.then((choiceResult) => {
                            if (choiceResult.outcome === 'accepted') {
                                installBtn.style.display = 'none';
                            }
                            deferredPrompt = null;
                        });
                    });
                }
            });

            if ('serviceWorker' in navigator) {
                window.addEventListener('load', () => {
                    navigator.serviceWorker.register('/sw.js');
                });
            }
        </script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex">
            <!-- Left Side (Image) -->
            <div class="hidden lg:flex lg:w-1/2 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');">
                <div class="w-full flex items-center justify-center bg-blue-900 bg-opacity-75 text-white p-12 backdrop-blur-sm">
                    <div class="max-w-xl">
                        <div class="mb-4">
                            <svg class="h-12 w-12 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <h1 class="text-5xl font-extrabold mb-6 drop-shadow-lg tracking-tight">Society Management System</h1>
                        <p class="text-lg font-medium text-blue-100 leading-relaxed shadow-sm">Experience seamless community living. Manage monthly maintenance, raise complaints, and stay updated effortlessly from your personalized dashboard.</p>
                        
                        <div class="mt-10 flex space-x-4">
                            <div class="flex items-center space-x-2 text-sm text-blue-200">
                                <svg class="h-5 w-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                <span>Fast Payments</span>
                            </div>
                            <div class="flex items-center space-x-2 text-sm text-blue-200">
                                <svg class="h-5 w-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                <span>Automated Receipts</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side (Login) -->
            <div class="w-full lg:w-1/2 flex flex-col justify-center items-center bg-gray-50 px-6 py-12">
                <div class="w-full max-w-md">
                    <div class="text-center mb-8">
                        <svg class="w-16 h-16 mx-auto text-indigo-600 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <h2 class="text-3xl font-extrabold text-gray-900">Welcome Back</h2>
                        <p class="mt-2 text-sm text-gray-600">Please enter your details to sign in.</p>
                        
                        <button id="pwa-install-btn" style="display: none;" class="mt-4 items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                            Download / Install App
                        </button>
                    </div>

                    <div class="bg-white px-8 py-10 shadow-2xl rounded-2xl border border-gray-100">
                        {{ $slot }}
                    </div>
                    
                    <p class="mt-8 text-center text-xs text-gray-500">
                        &copy; {{ date('Y') }} Society Management System. All rights reserved.
                    </p>
                </div>
            </div>
        </div>
    </body>
</html>
