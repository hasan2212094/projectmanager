@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto p-6">

        <div class="bg-white p-4 rounded shadow h-[400px] overflow-y-auto" id="chatBox">
        </div>

        <div class="flex mt-4 gap-2">
            <input id="message" class="flex-1 border p-2 rounded" placeholder="Tanya sesuatu...">
            <button onclick="sendMessage()" class="bg-blue-500 text-white px-4 rounded">Kirim</button>
        </div>

    </div>

    <script>
        function sendMessage() {
            let msg = document.getElementById('message').value;

            fetch('/chat/send', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        message: msg
                    })
                })
                .then(res => res.json())
                .then(data => {
                    let chatBox = document.getElementById('chatBox');

                    chatBox.innerHTML += `<div><b>Kamu:</b> ${msg}</div>`;
                    chatBox.innerHTML += `<div><b>AI:</b> ${data.reply}</div>`;

                    document.getElementById('message').value = '';
                });
        }
    </script>
@endsection
