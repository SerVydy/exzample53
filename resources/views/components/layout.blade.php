<!doctype html>
<html>

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @vite('resources/css/app.css')
    <title>{{ $title }}</title>
</head>

<body class="flex flex-col h-screen">
    @if (session('ok'))
        <div class="py-2 bg-green-600 text-center text-white">
            {{ session('ok') }}
        </div>
    @endif
    @if (session('error'))
        <div class="py-2 bg-red-600 text-center text-white">
            {{ session('error') }}
        </div>
    @endif

    <header class="flex justify-between border-b border-b-gray-300 px-1 md:px-6 lg:px-8 py-2">
        <x-header.a route="home">home</x-header.a>
        <nav>
            {{-- <x-header.a >About</x-header.a> --}}
            nav menu
        </nav>
        <ul>
            <li>
                @guest
                    <x-header.a route="login">Login</x-header.a>
                    <x-header.a route="register.index">Register</x-header.a>
                @endguest
                @auth
                    <x-header.a route="logout">Exit</x-header.a>
                @endauth

            </li>
        </ul>

    </header>
    <main class="flex-grow">
        {{ $slot }}
    </main>
    <footer>
        &copy 2025
    </footer>
</body>

</html>
