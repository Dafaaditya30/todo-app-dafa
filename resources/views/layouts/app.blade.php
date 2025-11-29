<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ config('app.name', 'todo-app') }}</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0D0F1A, #1A1C29);
        }

        .glass {
            backdrop-filter: blur(14px);
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .gold {
            color: #C7A34B;
        }

        .gold-bg {
            background-color: #C7A34B;
        }
    </style>
</head>

<body class="text-gray-200 flex">

    <!-- SIDEBAR -->
    <aside class="glass fixed left-0 top-0 h-full w-64 px-6 py-8 flex flex-col shadow-xl">

        <!-- LOGO -->
        <a href="{{ route('todolists.index') }}" 
            class="flex items-center gap-3 mb-10 font-semibold text-xl tracking-wide text-white hover:opacity-80 transition">

            <div class="w-10 h-10 gold-bg rounded-lg flex items-center justify-center shadow-lg">
                <svg xmlns="http://www.w3.org/2000/svg" 
                    fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="#0D0F1A"
                    class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 9.5L12 4l9 5.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1V9.5z" />
                </svg>
            </div>

            <span class="tracking-wider gold font-semibold">To do App</span>
        </a>

        <!-- MENU -->
        <nav class="flex flex-col space-y-3 text-sm">

            <a href="{{ route('todolists.index') }}" 
                class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-white/10 transition">
                <span>Daftar Tugas</span>
            </a>
        </nav>

        <!-- FOOTER -->
        <div class="mt-auto pt-6 text-xs text-gray-400">
            © {{ date('Y') }} <span class="gold">Todo-app</span>
        </div>

    </aside>


    <!-- MAIN CONTENT (GESER KE KANAN) -->
    <main class="flex-1 ml-64 px-6 py-12 min-h-screen">
        @yield('content')
    </main>


    <!-- SortableJS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>

</body>
