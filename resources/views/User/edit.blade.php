@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto mt-10">

        <div class="bg-white shadow-lg rounded-xl border border-gray-200">

            <!-- Header -->
            <div class="border-b px-6 py-4">
                <h2 class="text-xl font-semibold text-gray-800">
                    Edit User
                </h2>
            </div>

            <!-- Form -->
            <form action="{{ route('user.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="p-6 space-y-5">

                    <!-- Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">
                            Nama
                        </label>

                        <input type="text" name="name" value="{{ old('name', $user->name) }}"
                            class="w-full mt-1 px-4 py-2 border rounded-lg">
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">
                            Email
                        </label>

                        <input type="email" name="email" value="{{ old('email', $user->email) }}"
                            class="w-full mt-1 px-4 py-2 border rounded-lg">
                    </div>

                    <!-- Role -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">
                            Role
                        </label>

                        <select name="role_id" class="w-full mt-1 px-4 py-2 border rounded-lg">

                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}" {{ $user->role_id == $role->id ? 'selected' : '' }}>
                                    {{ $role->name }}
                                </option>
                            @endforeach

                        </select>

                    </div>

                    <!-- Password -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">
                            Password (Kosongkan jika tidak diubah)
                        </label>

                        <input type="password" name="password" class="w-full mt-1 px-4 py-2 border rounded-lg">
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">
                            Konfirmasi Password
                        </label>

                        <input type="password" name="password_confirmation" class="w-full mt-1 px-4 py-2 border rounded-lg">
                    </div>

                </div>

                <!-- Footer -->
                <div class="flex justify-end gap-3 px-6 py-4 border-t bg-gray-50 rounded-b-xl">

                    <a href="{{ route('user.index') }}" class="px-4 py-2 rounded-lg border text-gray-600">
                        Batal
                    </a>

                    <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg">
                        Update
                    </button>

                </div>

            </form>

        </div>

    </div>
@endsection
