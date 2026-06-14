@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Forgot Password</h1>
<form method="POST" action="/forgot-password" class="bg-white p-6 rounded shadow">
    @csrf
    <div class="mb-4">
        <label class="block mb-1">Email</label>
        <input type="email" name="email" required class="w-full border p-2 rounded" />
    </div>
    <div>
        <button class="bg-yellow-600 text-white px-4 py-2 rounded">Send Reset Link</button>
    </div>
</form>
@endsection