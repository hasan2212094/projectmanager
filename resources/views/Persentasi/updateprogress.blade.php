@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto mt-10">

        <div class="bg-white shadow-lg rounded-xl border">

            <!-- HEADER -->
            <div class="px-6 py-4 border-b">
                <h2 class="text-xl font-semibold">Update Progress</h2>
            </div>

            <!-- ALERT -->
            @if (session('success'))
                <div class="m-4 p-3 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="m-4 p-3 bg-red-100 text-red-700 rounded">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="m-4 p-3 bg-red-100 text-red-700 rounded">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- FORM -->
            <form action="{{ route('presentasi.updateprogress', $data->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="p-6 grid grid-cols-2 gap-5">

                    <!-- STATUS PEKERJAAN -->
                    <div>
                        <label class="text-sm font-medium">Status Pekerjaan</label>
                        <select name="status_pekerjaan" class="w-full border rounded p-2 mt-1">

                            <option value="0"
                                {{ old('status_pekerjaan', $data->status_pekerjaan) == 0 ? 'selected' : '' }}>
                                Pending
                            </option>

                            <option value="1"
                                {{ old('status_pekerjaan', $data->status_pekerjaan) == 1 ? 'selected' : '' }}>
                                Progress
                            </option>

                            <option value="2"
                                {{ old('status_pekerjaan', $data->status_pekerjaan) == 2 ? 'selected' : '' }}>
                                Done
                            </option>

                        </select>
                    </div>

                    <!-- PERSENTASE -->
                    <div>
                        <label class="text-sm font-medium">Persentase (%)</label>
                        <input type="number" name="persentase" value="{{ old('persentase', $data->persentase) }}"
                            min="0" max="100" required class="w-full border rounded p-2 mt-1"
                            placeholder="0 - 100">
                    </div>

                    <!-- UPLOAD IMAGE -->
                    <div class="col-span-2">
                        <label class="text-sm font-medium">Upload Foto (bisa banyak)</label>

                        <input type="file" name="images[]" multiple onchange="previewImages(event)"
                            class="w-full border rounded p-2 mt-1">

                        <!-- PREVIEW -->
                        <div id="preview" class="grid grid-cols-4 gap-2 mt-3"></div>
                    </div>

                    <!-- KETERANGAN -->
                    <div class="col-span-2">
                        <label class="text-sm font-medium">Keterangan</label>
                        <textarea name="keterangan" rows="3" class="w-full border rounded p-2 mt-1" placeholder="Masukkan keterangan...">{{ old('keterangan', $data->keterangan) }}</textarea>
                    </div>

                </div>

                <!-- BUTTON -->
                <div class="flex justify-end px-6 py-4 border-t">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded">
                        Update Progress
                    </button>
                </div>
            </form>

            <!-- FOTO LAMA -->
            <div class="p-6 border-t">
                <h3 class="font-semibold mb-3">Foto Progress Sebelumnya</h3>

                <div class="grid grid-cols-4 gap-3">
                    @if ($data->images_progress && $data->images_progress->count())
                        @foreach ($data->images_progress as $img)
                            <div>
                                <img src="{{ asset('storage/' . $img->image_path) }}"
                                    class="w-full h-24 object-cover rounded shadow hover:scale-105 transition">

                                @if ($data->keterangan)
                                    <p class="text-xs mt-1 text-gray-600">
                                        {{ $data->keterangan }}
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    @else
                        <p class="text-gray-500 text-sm">Belum ada foto progress</p>
                    @endif
                </div>
            </div>

        </div>

    </div>

    <!-- SCRIPT PREVIEW -->
    <script>
        function previewImages(event) {
            let preview = document.getElementById('preview');
            preview.innerHTML = '';

            for (let file of event.target.files) {
                let reader = new FileReader();

                reader.onload = function(e) {
                    let img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = "w-full h-24 object-cover rounded shadow";
                    preview.appendChild(img);
                }

                reader.readAsDataURL(file);
            }
        }
    </script>

@endsection
