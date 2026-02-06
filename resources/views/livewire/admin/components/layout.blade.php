<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="user-id" content="{{ Auth::id() }}">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
        <title>{{ config('app.name') }} - 社内用</title>
        @vite(['resources/js/admin.js'], 'build/admin')
        @livewireStyles
    </head>
    <body>
        @if (auth()->check())
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="dropdown-item">サインアウト</button>
        </form>
        @endif
        <div class="main-container">
            {{ $slot }}
        </div>
        @livewireScripts
    </body>
</html>
