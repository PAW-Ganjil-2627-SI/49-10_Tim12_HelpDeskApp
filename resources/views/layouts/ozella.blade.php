<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Helpdesk IT')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-50 text-gray-800">

    <nav class="bg-white shadow">
        <div class="container mx-auto px-6 py-4 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('dashboard') }}" class="text-xl font-bold text-blue-800">
                Helpdesk IT
            </a>

            <div class="flex flex-wrap items-center gap-5 text-sm font-medium">
                <a href="{{ route('complaint.preview') }}" class="text-blue-700 hover:underline">Form Pengaduan</a>

                @auth
                    <a href="{{ route('dashboard') }}" class="text-blue-700 hover:underline">Dashboard</a>
                    <a href="{{ route('categories.index') }}" class="text-blue-700 hover:underline font-bold">Kategori Masalah</a>
                    <a href="{{ route('teknisi') }}" class="text-blue-700 hover:underline">Teknisi</a>
                    <a href="{{ route('keahlian') }}" class="text-blue-700 hover:underline">Keahlian</a>
                    <a href="{{ route('ekspedisi.index') }}" class="text-blue-700 hover:underline">Knowledge Base</a>
                    <a href="{{ route('pc-assets.index') }}" class="text-blue-700 hover:underline">Aset PC</a>

                    <span class="text-gray-500">Halo, {{ auth()->user()->name }}</span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-red-500 text-white py-2 px-5 rounded-full hover:bg-red-600">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="bg-blue-600 text-white py-2 px-5 rounded-full hover:bg-blue-700">
                        Login
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container mx-auto p-6">
        @if (session('success'))
            <div class="bg-green-500 text-white p-4 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>
