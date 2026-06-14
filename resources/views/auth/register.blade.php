@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Register</h1>
<form method="POST" action="/register" class="bg-white p-6 rounded shadow">
    @csrf
    <div class="mb-4">
        <label class="block mb-1">Name</label>
        <input type="text" name="name" required class="w-full border p-2 rounded" />
    </div>
    <div class="mb-4">
        <label class="block mb-1">Email</label>
        <input type="email" name="email" required class="w-full border p-2 rounded" />
    </div>
    <div class="mb-4">
        <label class="block mb-1">Password</label>
        <input type="password" name="password" required class="w-full border p-2 rounded" />
    </div>
    <div class="mb-4">
        <label class="block mb-1">Confirm Password</label>
        <input type="password" name="password_confirmation" required class="w-full border p-2 rounded" />
    </div>
    <div>
        <button class="bg-green-600 text-white px-4 py-2 rounded">Register</button>
    </div>
</form>
@endsection