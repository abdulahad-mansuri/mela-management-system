<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-950">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Mela ERP') }} - Portal</title>
        <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">

        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- FontAwesome & SweetAlert2 & Alpine.js CDNs for premium interactions -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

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
                <div class="flex flex-col items-center mb-6">
                    <div class="flex items-center justify-center mb-1">
                        <img src="{{ asset('logo.png') }}" alt="Logo" class="h-28 w-auto max-w-[260px] object-contain rounded-2xl shadow-xl">
                    </div>
                    <h1 class="mt-2 text-xl font-bold tracking-tight text-white bg-gradient-to-r from-white to-slate-400 bg-clip-text text-transparent">{{ \App\Models\Setting::getValue('company_name', 'Mela ERP') }}</h1>
                    <p class="text-[10px] text-slate-500 mt-0.5 font-bold uppercase tracking-wider">India's Premium Fair Management System</p>
                </div>

                <!-- Form Card -->
                <div class="overflow-hidden rounded-3xl border border-slate-800 bg-slate-900/80 p-8 shadow-2xl backdrop-blur-xl">
                    {{ $slot }}

                    <!-- Credit Footer -->
                    <div class="mt-6 pt-4 border-t border-slate-800/80 text-center">
                        <a href="https://abdulahad-mansuri.github.io/abdulahad-portfolio/" 
                           target="_blank" 
                           class="text-[10px] font-semibold text-slate-500 hover:text-indigo-400 transition-colors duration-200">
                            Developed by <span class="text-slate-400">Abdulahad Mansuri</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
