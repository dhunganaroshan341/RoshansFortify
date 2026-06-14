@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Two-Factor Challenge</h1>
<form method="POST" action="/two-factor-challenge" class="bg-white p-6 rounded shadow">
    @csrf
    <div class="mb-4">
        <label class="block mb-1">One-Time Password</label>
        <input type="text" name="code" required class="w-full border p-2 rounded" />
    </div>
    <div>
        <button class="bg-indigo-600 text-white px-4 py-2 rounded">Verify</button>
    </div>
</form>
@endsection