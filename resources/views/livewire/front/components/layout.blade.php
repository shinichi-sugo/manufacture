<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="user-id" content="{{ Auth::id() }}">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
        <title>BootRock - {{ config('app.name') }}</title>
        @vite(['resources/js/front.js'], 'build/admin')
        @livewireStyles
    </head>
    <body>
        <div class="main-container">
            {{ $slot }}
        </div>
        @livewireScripts
    </body>
</html>
