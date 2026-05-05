<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Ekstrakurikuler')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen">
    <nav class="bg-white shadow mb-6">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <a href="/" class="text-xl font-bold text-green-700">Ekstrakurikuler</a>
            <div>
                @auth
                    <div class="relative inline-block text-left group">
                        <button type="button" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 focus:outline-none">
                            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="7" r="4"/><path d="M5.5 21a7.5 7.5 0 0 1 13 0"/></svg>
                            {{ Auth::user()->name }}
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="hidden group-hover:block absolute right-0 mt-2 w-48 bg-white border rounded shadow-lg z-50">
                            <div class="px-4 py-2 text-gray-700 border-b">{{ Auth::user()->email }}</div>
                            <a href="{{ route('profile') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Profil</a>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Logout</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-green-700 hover:underline mr-4">Login</a>
                    <a href="{{ route('register') }}" class="text-green-700 hover:underline">Register</a>
                @endauth
            </div>
        </div>
    </nav>
    <div class="container mx-auto py-8">
        @yield('content')
    </div>
    <script>
        // Dropdown profil
        document.querySelectorAll('.group').forEach(function(group) {
            group.addEventListener('mouseenter', function() {
                this.querySelector('div').classList.remove('hidden');
            });
            group.addEventListener('mouseleave', function() {
                this.querySelector('div').classList.add('hidden');
            });
        });
    </script>
</body>
</html>
