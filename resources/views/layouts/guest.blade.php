<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-950">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Mela ERP') }} - Portal</title>

        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body {
                font-family: 'Outfit', sans-serif;
            }
        </style>
    </head>
    <body class="h-full text-slate-100 antialiased bg-slate-950">
        <div class="relative min-h-screen flex flex-col justify-center items-center px-4 py-12 overflow-hidden">
            <!-- Background Glows -->
            <div class="absolute -left-1/4 -top-1/4 h-[600px] w-[600px] rounded-full bg-indigo-500/10 blur-3xl"></div>
            <div class="absolute -right-1/4 -bottom-1/4 h-[600px] w-[600px] rounded-full bg-violet-500/10 blur-3xl"></div>

            <div class="relative z-10 w-full sm:max-w-md">
                <!-- Logo -->
                <div class="flex flex-col items-center mb-8">
                    @if($logoPath = \App\Models\Setting::getValue('logo'))
                        <div class="flex items-center justify-center mb-1">
                            <img src="{{ asset('storage/' . $logoPath) }}" alt="Logo" class="h-16 w-auto max-w-[180px] object-contain rounded-xl shadow-lg border border-slate-800">
                        </div>
                    @else
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-tr from-violet-600 to-indigo-500 shadow-xl shadow-indigo-500/20">
                            <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        </div>
                    @endif
                    <h1 class="mt-4 text-2xl font-bold tracking-tight text-white bg-gradient-to-r from-white to-slate-400 bg-clip-text text-transparent">{{ \App\Models\Setting::getValue('company_name', 'Mela ERP') }}</h1>
                    <p class="text-xs text-slate-500 mt-1 font-medium">India's Premium Fair & Festival Management System</p>
                </div>

                <!-- Form Card -->
                <div class="overflow-hidden rounded-3xl border border-slate-800 bg-slate-900/80 p-8 shadow-2xl backdrop-blur-xl">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
