@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Login</h1>
<form method="POST" action="/login" class="bg-white p-6 rounded shadow">
    @csrf
    <div class="mb-4">
        <label class="block mb-1">Email</label>
        <input type="email" name="email" required autofocus class="w-full border p-2 rounded" />
    </div>
    <div class="mb-4">
        <label class="block mb-1">Password</label>
        <input type="password" name="password" required class="w-full border p-2 rounded" />
    </div>
    <div class="flex items-center justify-between">
        <button class="bg-blue-600 text-white px-4 py-2 rounded">Login</button>
        <a href="/register" class="text-sm text-blue-600">Register</a>
    </div>
</form>
@endsection