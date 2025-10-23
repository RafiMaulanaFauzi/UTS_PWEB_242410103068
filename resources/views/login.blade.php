@extends('layouts.layoutLogin') 

@section('content')
<div class="max-w-md mx-auto mt-20 p-8 bg-white rounded-xl shadow-lg">
    <h2 class="text-2xl font-bold text-center text-blue-600 mb-6">Login</h2>

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('login.tekan') }}" method="POST">
        @csrf
        <div class="mb-5">
            <label class="block text-gray-700 mb-2 font-medium">Username</label>
            <input type="text" name="username" required placeholder="Masukkan username..."
                   class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="mb-5">
            <label class="block text-gray-700 mb-2 font-medium">Password</label>
            <input type="password" name="password" required placeholder="Masukkan password..."
                   class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Login</button>
    </form>
</div>
@endsection
