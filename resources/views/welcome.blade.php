@extends('layouts.app')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-500 to-indigo-600">

        <div class="bg-white/10 backdrop-blur-lg p-8 rounded-2xl shadow-xl w-full max-w-md border border-white/20">

            <h2 class="text-2xl font-bold text-white text-center mb-6">
                Login Dashboard
            </h2>

            @if ($errors->any())
                <div class="mb-4 text-red-200 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- EMAIL -->
                <div class="mb-4">
                    <label class="text-white text-sm">Email</label>
                    <input type="email" name="email" required
                        class="w-full mt-1 px-4 py-2 rounded-lg bg-white/20 text-white placeholder-white/70 focus:outline-none focus:ring-2 focus:ring-white"
                        placeholder="Masukkan email">
                </div>

                <!-- PASSWORD -->
                <div class="mb-6">
                    <label class="text-white text-sm">Password</label>
                    <input type="password" name="password" required
                        class="w-full mt-1 px-4 py-2 rounded-lg bg-white/20 text-white placeholder-white/70 focus:outline-none focus:ring-2 focus:ring-white"
                        placeholder="Masukkan password">
                </div>

                <!-- BUTTON -->
                <button type="submit"
                    class="w-full bg-white text-blue-600 font-semibold py-2 rounded-lg hover:bg-gray-100 transition">
                    Login
                </button>

            </form>

        </div>

    </div>
@endsection
