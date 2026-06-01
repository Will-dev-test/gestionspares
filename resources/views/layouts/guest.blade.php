<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'GestionSpares') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-50">
        <div class="min-h-screen flex flex-col">
            <div class="w-full flex justify-end px-6 pt-6">
                @include('components.locale-switcher')
            </div>
            <div class="flex-1 flex flex-col justify-center items-center px-4 pb-12">
                <div class="mb-6 flex items-center gap-2">
                    <div class="w-10 h-10 rounded-xl bg-orange-500 flex items-center justify-center text-white font-bold">GS</div>
                    <span class="text-xl font-semibold text-gray-800">GestionSpares</span>
                </div>
                <div class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-gray-100 px-8 py-8">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
