<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Medical Clinic Management') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">
    <nav class="bg-white shadow mb-8">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ url('/') }}" class="text-xl font-bold text-blue-600">{{ config('app.name', 'Medical Clinic Management') }}</a>
            @auth
                <div class="flex items-center gap-4">
                    @if (auth()->user()->hasRole(\App\Models\User::ROLE_ADMIN) && auth()->user()->hasVerifiedEmail())
                        <a href="{{ route('register.form') }}" class="text-blue-600">Add staff user</a>
                    @endif
                    <span class="text-gray-600">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-gray-700 underline">Log out</button>
                    </form>
                </div>
            @endauth
        </div>
    </nav>
    <main>
        @if (session('status'))
            <div class="max-w-md mx-auto mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>
