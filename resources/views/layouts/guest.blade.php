<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Life OS') }}</title>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col justify-center items-center bg-gray-50 px-4">

            <!-- Logo & Titre -->
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold tracking-tight" style="color: #534AB7;">Life OS</h1>
                <p class="mt-2 text-sm text-gray-500">Votre système de vie personnel</p>
            </div>

            <!-- Card -->
            <div class="w-full max-w-md bg-white rounded-2xl shadow-lg px-8 py-8">
                {{ $slot }}
            </div>

        </div>
    </body>
</html>
