@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto mt-10 p-6 bg-white rounded shadow">
    <h2 class="text-2xl font-bold mb-6">Forgot password</h2>
    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="mb-4">
            <label for="email" class="block text-gray-700">Email</label>
            <input type="email" name="email" id="email" class="w-full border rounded px-3 py-2" value="{{ old('email') }}" required autofocus>
            @error('email')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
        </div>
        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded">Email reset link</button>
        <div class="mt-4 text-center">
            <a href="{{ route('login') }}" class="text-blue-600">Back to login</a>
        </div>
    </form>
</div>
@endsection
