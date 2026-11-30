@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto mt-10 p-6 bg-white rounded shadow">
    <h2 class="text-2xl font-bold mb-2">Dashboard</h2>
    <p class="text-gray-700">Welcome, {{ auth()->user()->name }}. You are signed in as <strong>{{ ucfirst(auth()->user()->role) }}</strong>.</p>
</div>
@endsection
