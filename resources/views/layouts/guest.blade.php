<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body {
                font-family: 'Inter', sans-serif;
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased bg-[#1E3A8A] min-h-screen flex items-center justify-center p-4">
        
        <!-- Main Container -->
        <div class="flex flex-col lg:flex-row w-full max-w-5xl bg-white shadow-2xl overflow-hidden min-h-[600px] border border-gray-100 rounded-2xl">
            
            <!-- Left Side (Form) -->
            <div class="w-full lg:w-[55%] flex flex-col justify-center px-8 py-10 sm:px-12 relative">
                
                <!-- Header (Logo & Sign Up Link) -->

                <div class="w-full max-w-md mx-auto mt-12">
                    <h2 class="text-3xl font-bold text-gray-900 tracking-tight mb-2">Login Ke Sistem Voucher</h2>
                    <p class="text-sm text-gray-500 mb-8">
                        Ini adalah Sistem Pengajuan Voucher PT. Inti Bumi Perkasa
                    </p>

                    <!-- Page Content (Login Form) -->
                    {{ $slot }}
                </div>
            </div>
            
            <!-- Right Side (Illustration) -->
            <div class="hidden lg:block lg:w-[45%] relative bg-[#0b0c10]">
                <img class="absolute inset-0 h-full w-full object-cover opacity-90" src="{{ asset('assets/logo.png') }}" alt="Night Sky">
                </div>
            </div>
        </div>

    </body>
</html>
