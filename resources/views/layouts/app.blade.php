<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ darkMode: false }" x-init="darkMode = localStorage.getItem('darkMode') === 'true'"
    :class="{ 'dark': darkMode }">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="font-sans antialiased bg-gray-100 dark:bg-gray-900">

    <div class="flex min-h-screen">

        <!-- SIDEBAR -->
        <aside class="w-64 bg-gray-900 dark:bg-gray-800 text-white">

            <div class="p-6 text-xl font-bold border-b border-gray-700">
                PT. SRIBARU INDAH SEJAHTERA
            </div>

            <nav class="mt-6">

                <a href="{{ route('dashboard') }}" class="block px-6 py-3 hover:bg-gray-800">
                    Dashboard
                </a>
                <div x-data="{ open: false }">

                    <div>
                        <button onclick="toggleMenu()"
                            class="w-full px-6 py-3 hover:bg-gray-800 flex justify-between items-center">

                            <span>Master Data</span>
                            <span id="arrow">▼</span>

                        </button>

                        <div id="submenu" class="hidden bg-gray-800 text-sm">

                            <a href="{{ route('roles.index') }}" class="block px-10 py-2 hover:bg-gray-700">
                                Role
                            </a>

                            <a href="{{ route('user.index') }}" class="block px-10 py-2 hover:bg-gray-700">
                                Users
                            </a>

                            <a href="{{ route('pt.index') }}" class="block px-10 py-2 hover:bg-gray-700">
                                Perusahaan
                            </a>

                            <a href="{{ route('workorder.index') }}" class="block px-10 py-2 hover:bg-gray-700">
                                Work Order
                            </a>

                        </div>
                    </div>
                    <a href="{{ route('presentasi.index') }}" class="block px-6 py-3 hover:bg-gray-800">
                        Reports
                    </a>

            </nav>

        </aside>


        <!-- CONTENT -->
        <div class="flex-1 flex flex-col">

            <!-- TOPBAR -->
            <header class="bg-white dark:bg-gray-800 shadow px-6 py-4 flex justify-between items-center">

                <div class="text-lg font-semibold text-gray-800 dark:text-gray-100">
                    {{ $header ?? 'Dashboard' }}
                </div>

                <div class="flex items-center gap-4">

                    <!-- USER DROPDOWN -->
                    <div class="relative" x-data="{ open: false }">

                        <button @click="open = !open" class="flex items-center gap-2 text-gray-700 dark:text-gray-200">

                            <span>{{ Auth::user()->name }}</span>

                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>

                        </button>

                        <!-- DROPDOWN -->
                        <div x-show="open" @click.outside="open = false" x-transition
                            class="absolute right-0 mt-2 w-40
    bg-white dark:bg-gray-800
    border dark:border-gray-700
    rounded-lg shadow-lg">

                            <a href="#" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">
                                Profile
                            </a>

                            <a href="#" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">
                                Settings
                            </a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="w-full text-left px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 text-red-500">
                                    Logout
                                </button>
                            </form>

                            <!-- DARK MODE BUTTON -->
                            <div class="flex justify-center py-2 border-t dark:border-gray-700">

                                <button @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode)"
                                    class="p-2 rounded-lg bg-gray-200 dark:bg-gray-700">

                                    <span x-show="!darkMode">🌙</span>
                                    <span x-show="darkMode">☀️</span>

                                </button>

                            </div>

                        </div>

                    </div>

                </div>

            </header>


            <!-- PAGE CONTENT -->
            <main class="p-6">

                <div
                    class="bg-white dark:bg-gray-800
                           text-gray-800 dark:text-gray-100
                            rounded-lg shadow p-6">

                    <main>
                        @yield('content')
                    </main>

                </div>

            </main>

        </div>

    </div>

</body>
<script>
    function toggleMenu() {
        const menu = document.getElementById("submenu");
        const arrow = document.getElementById("arrow");

        menu.classList.toggle("hidden");

        if (menu.classList.contains("hidden")) {
            arrow.innerHTML = "▼";
        } else {
            arrow.innerHTML = "▲";
        }
    }
</script>

</html>
