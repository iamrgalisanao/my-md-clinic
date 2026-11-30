@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto mt-10 p-6 bg-white rounded shadow">
    <h2 class="text-2xl font-bold mb-4">Verify your email</h2>
    <p class="text-gray-700 mb-4">Before continuing, please verify your email address using the link we emailed you.</p>
    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded">Resend verification email</button>
    </form>
</div>
@endsection
