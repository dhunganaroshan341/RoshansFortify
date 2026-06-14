@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Reset Password</h1>
<form method="POST" action="/reset-password" class="bg-white p-6 rounded shadow">
    @csrf
    <input type="hidden" name="token" value="{{ $request->route('token') }}">
    <div class="mb-4">
        <label class="block mb-1">Email</label>
        <input type="email" name="email" value="{{ old('email', $request->email) }}" required
            class="w-full border p-2 rounded" />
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
        <button class="bg-blue-600 text-white px-4 py-2 rounded">Reset Password</button>
    </div>
</form>
@endsection