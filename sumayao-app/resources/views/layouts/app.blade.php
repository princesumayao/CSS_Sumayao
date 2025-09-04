<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Laravel Demo')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600&display=swap" rel="stylesheet">
</head>

<body class="text-center bg-[#F5E7DE] font-[Hanken\ Grotesk] text-black pb-20">

<div class="px-10">
    <nav class="flex justify-between items-center bg-red/10 py-4 border-b border-white/10">
        <div>
            <a href="/">
                <img src="{{ asset('images/logo.svg') }}" alt="logokopo">
            </a>
        </div>

        <div class="space-x-6 font-bold">
            <a href="/">Home</a>
            <a href="/about">About</a>
            <a href="/contact">Contact</a>
        </div>
    </nav>

    <main class="mt-10 max-w-[986px] mx-auto">
        @yield('content')
    </main>
</div>

@yield('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</body>
</html>
