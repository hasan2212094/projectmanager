@extends('layouts.app')

@section('content')
    <style>
        body {
            background: #eaf3fb;
            overflow: hidden;
        }

        .dashboard-container {
            height: 92vh;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 10px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        canvas {
            max-height: 120px !important;
        }
    </style>

    <div class="max-w-7xl mx-auto dashboard-container text-xs">

        <!-- HEADER -->
        <div class="card bg-green-600 text-white text-center grid grid-cols-6">
            <div>{{ $total }}<br>Project</div>
            <div>{{ $pending + $progress + $done }}<br>Activity</div>
            <div>{{ $done }}<br>Done</div>
            <div>{{ $pending }}<br>Pending</div>
            <div>{{ $progress }}<br>Progress</div>
            <div>{{ number_format($avgProgress, 1) }}%<br>Avg</div>
        </div>

        <!-- ROW 1 -->
        <div class="grid grid-cols-4 gap-2 flex-1">

            <!-- LEFT SUMMARY -->
            <div class="card flex flex-col justify-center items-center p-4 space-y-2">

                <!-- Logo PT -->
                <img src="{{ asset('build/assets/images/logo-pt.pgn.png') }}" class="w-16 h-16 object-contain">

                <!-- Title -->
                <h4 class="text-center font-semibold">OVERALL</h4>

                <!-- Persentase -->
                <h1 class="text-3xl font-bold text-purple-600">
                    {{ number_format($avgProgress, 1) }}%
                </h1>

                <!-- Project in progress -->
                <div class="text-sm text-gray-600 text-center">
                    <span class="font-semibold">Project On Progress:</span><br>

                    @forelse ($persentasis as $p)
                        <div>• {{ $p->project }}</div>
                    @empty
                        <div class="text-gray-400">Tidak ada project</div>
                    @endforelse
                </div>
            </div>
            <!-- BAR -->
            <div class="card">
                <h4 class="font-semibold text-xs mb-1">Activity</h4>
                <canvas id="barChart"></canvas>
            </div>

            <!-- PIE -->
            <div class="card">
                <h4 class="font-semibold text-xs mb-1">Distribusi</h4>
                <canvas id="pieChart"></canvas>
            </div>

            <!-- WORKLOAD -->
            <div class="card">
                <h4 class="font-semibold text-xs mb-1">Workload</h4>
                <canvas id="workloadChart"></canvas>
            </div>

        </div>

        <!-- ROW 2 -->
        <div class="grid grid-cols-2 gap-2 flex-1">

            <!-- S CURVE -->
            <div class="card">
                <h4 class="font-semibold text-xs mb-1">S-Curve</h4>
                <canvas id="sCurveChart"></canvas>
            </div>

            <!-- TABLE -->
            <div class="card overflow-auto">
                <h4 class="font-semibold text-xs mb-1">Project</h4>

                <table class="w-full text-xs">
                    <tbody>
                        @foreach ($persentasis->take(7) as $p)
                            <tr class="border-b">
                                <td>{{ $p->nama_project ?? '-' }}</td>
                                <td class="text-right">
                                    @if ($p->status_pekerjaan == 0)
                                        <span class="text-yellow-600">Pending</span>
                                    @elseif($p->status_pekerjaan == 1)
                                        <span class="text-blue-600">Progress</span>
                                    @else
                                        <span class="text-green-600">Done</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>

        </div>

    </div>

    <!-- ================== CHART ================== -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        new Chart(document.getElementById('barChart'), {
            type: 'bar',
            data: {
                labels: ['Pending', 'Progress', 'Done'],
                datasets: [{
                    data: [{{ $pending }}, {{ $progress }}, {{ $done }}]
                }]
            }
        });

        new Chart(document.getElementById('pieChart'), {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Progress', 'Done'],
                datasets: [{
                    data: [{{ $pending }}, {{ $progress }}, {{ $done }}]
                }]
            }
        });

        new Chart(document.getElementById('workloadChart'), {
            type: 'bar',
            data: {
                labels: ['Nov', 'Dec', 'Jan'],
                datasets: [{
                    data: [34, 61, 6]
                }]
            }
        });

        new Chart(document.getElementById('sCurveChart'), {
            type: 'line',
            data: {
                labels: ['W1', 'W2', 'W3', 'W4'],
                datasets: [{
                        label: 'Plan',
                        data: [10, 40, 70, 100]
                    },
                    {
                        label: 'Actual',
                        data: [8, 30, 60, 90]
                    }
                ]
            }
        });
    </script>

    <!-- ================== CHATBOT (JANGAN DIUBAH) ================== -->

    <div id="chatToggle"
        class="fixed bottom-6 right-6 bg-blue-600 text-white w-14 h-14 flex items-center justify-center rounded-full shadow-lg cursor-pointer hover:scale-110 transition z-50 animate-bounce">
        🤖
    </div>

    <div id="chatContainer" class="fixed bottom-24 right-6 w-80 bg-white rounded-xl shadow-xl hidden flex-col z-50">

        <div class="bg-blue-600 text-white p-3 rounded-t-xl flex justify-between">
            <span>AI Assistant</span>
            <button onclick="toggleChat()">✕</button>
        </div>

        <div id="chatBox" class="p-3 h-64 overflow-y-auto space-y-2 bg-gray-50"></div>

        <div class="p-2 border-t flex gap-2">
            <input id="message" class="flex-1 border rounded px-2 py-1" placeholder="Tanya sesuatu...">
            <button onclick="sendMessage()" class="bg-blue-500 text-white px-3 rounded">➤</button>
        </div>

    </div>

    <script>
        function toggleChat() {
            document.getElementById('chatContainer').classList.toggle('hidden');
        }
        document.getElementById('chatToggle').onclick = toggleChat;

        function addMessage(msg, type) {
            let chat = document.getElementById('chatBox');
            let align = type === 'user' ? 'text-right' : 'text-left';
            let color = type === 'user' ? 'bg-blue-500 text-white' : 'bg-gray-200';

            chat.innerHTML += `<div class="${align}">
        <span class="${color} px-2 py-1 rounded inline-block">${msg}</span>
    </div>`;
            chat.scrollTop = chat.scrollHeight;
        }

        function sendMessage() {
            let input = document.getElementById('message');
            let msg = input.value;
            if (!msg) return;

            addMessage(msg, 'user');
            input.value = '';

            fetch("{{ route('chat.send') }}", {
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
                .then(data => addMessage(data.reply, 'ai'))
                .catch(() => addMessage('Error 😢', 'ai'));
        }

        document.getElementById('message').addEventListener("keypress", function(e) {
            if (e.key === "Enter") sendMessage();
        });
    </script>
@endsection
