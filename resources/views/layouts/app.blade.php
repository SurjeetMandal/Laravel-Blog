<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My Blog')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;0,9..144,700;1,9..144,500&family=Literata:ital,wght@0,400;0,500;1,400&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F7F5EF] text-[#211F1A] font-[Literata]">

    <header class="border-b-4 border-double border-[#211F1A]">
        <div class="max-w-3xl mx-auto px-6 py-8 flex flex-col items-center text-center">
            <a href="{{ route('home') }}" class="font-[Fraunces] text-4xl font-semibold tracking-tight">
                The Reading Room
            </a>
            <p class="font-[JetBrains_Mono] text-xs uppercase tracking-widest text-[#5B6B4F] mt-2">
                Notes &amp; essays
            </p>
        </div>

        <nav class="border-t border-[#E2DFD3]">
            <div class="max-w-3xl mx-auto px-6 py-3 flex justify-center gap-6 text-sm font-[JetBrains_Mono]">
                <a href="{{ route('home') }}" class="hover:text-[#5B6B4F] transition">Home</a>
                <a href="{{ route('posts.index') }}" class="hover:text-[#5B6B4F] transition">All Posts</a>

                @auth
                    <a href="{{ route('posts.create') }}" class="hover:text-[#5B6B4F] transition">Write</a>
                    <a href="{{ route('profile.edit') }}" class="hover:text-[#5B6B4F] transition">Profile</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="hover:text-[#B8863B] transition">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:text-[#5B6B4F] transition">Login</a>
                    <a href="{{ route('register') }}" class="hover:text-[#B8863B] transition">Register</a>
                @endauth
            </div>
        </nav>
    </header>

    <main class="max-w-3xl mx-auto px-6 py-12">
        @if (session('success'))
            <div class="mb-8 border-l-4 border-[#5B6B4F] bg-white px-4 py-3 text-sm">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mb-8 border-l-4 border-[#B8863B] bg-white px-4 py-3 text-sm">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-[#E2DFD3] mt-16">
        <p class="text-center font-[JetBrains_Mono] text-xs text-[#5B6B4F] py-8">
            &copy; {{ date('Y') }} The Reading Room — Bound in Laravel
        </p>
    </footer>

</body>
</html>
