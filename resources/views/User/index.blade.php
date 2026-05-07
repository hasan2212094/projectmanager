@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto mt-10 px-4">

        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                Daftar User
            </h1>

            <a href="{{ route('user.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg shadow">
                + Tambah User
            </a>
        </div>

        <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-100">

            <table class="min-w-full text-sm text-left">

                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-3 font-semibold text-gray-600">ID</th>
                        <th class="px-6 py-3 font-semibold text-gray-600">Name</th>
                        <th class="px-6 py-3 font-semibold text-gray-600">Email</th>
                        <th class="px-6 py-3 font-semibold text-gray-600">Role</th>
                        <th class="px-6 py-3 text-center font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @foreach ($users as $user)
                        <tr class="hover:bg-gray-50 transition">

                            <td class="px-6 py-4 text-gray-700">
                                {{ $user->id }}
                            </td>

                            <td class="px-6 py-4 font-medium text-gray-800">
                                {{ $user->name }}
                            </td>

                            <td class="px-6 py-4 font-medium text-gray-800">
                                {{ $user->email }}
                            </td>

                            <td class="px-6 py-4 font-medium text-gray-800">
                                {{ $user->role->name ?? 'No role' }}
                            </td>

                            <td class="px-6 py-4 font-medium text-gray-800">
                                {{ $user->pt->name ?? 'No perusahan' }}
                            </td>



                            <td class="px-6 py-4">

                                <div class="flex justify-center gap-3">

                                    <a href="{{ route('user.edit', $user->id) }}"
                                        class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded-md text-xs font-medium shadow">
                                        Edit
                                    </a>

                                    <form action="{{ route('user.destroy', $user->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" onclick="return confirm('Yakin hapus role ini?')"
                                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-md text-xs font-medium shadow">
                                            Delete
                                        </button>
                                    </form>

                                </div>

                            </td>

                        </tr>
                    @endforeach

                </tbody>

            </table>

        </div>

    </div>
@endsection
