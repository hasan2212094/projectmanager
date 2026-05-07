@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto mt-10">

        <div class="bg-white shadow-lg rounded-xl border border-gray-200">

            <!-- Header -->
            <div class="border-b px-6 py-4">
                <h2 class="text-xl font-semibold text-gray-800">
                    Tambah Perusahaan
                </h2>
                <p class="text-sm text-gray-500">
                    Silakan isi data perusahaan baru
                </p>
            </div>

            <!-- Form -->
            <form action="{{ route('pt.store') }}" method="POST">
                @csrf

                <div class="p-6 space-y-5">

                    <!-- Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">
                            Nama
                        </label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200 focus:border-blue-400">

                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>


                    <!-- Footer -->
                    <div class="flex justify-end gap-3 px-6 py-4 border-t bg-gray-50 rounded-b-xl">

                        <a href="{{ route('pt.index') }}"
                            class="px-4 py-2 rounded-lg border text-gray-600 hover:bg-gray-100">
                            Batal
                        </a>

                        <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 shadow">
                            Simpan
                        </button>

                    </div>

            </form>

        </div>

    </div>
@endsection
