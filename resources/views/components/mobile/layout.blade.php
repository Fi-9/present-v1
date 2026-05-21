<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="theme-color" content="#06b6d4">
        <title>{{ $title ?? 'SAMS Mobile' }}</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
        <style>
            [x-cloak] {
                display: none !important;
            }
        </style>
    </head>
    <body class="bg-slate-100 text-slate-950 antialiased">
        <main class="mx-auto min-h-screen max-w-[450px] overflow-hidden bg-slate-50 shadow-2xl shadow-slate-300/60">
            {{ $slot }}
        </main>
    </body>
</html>
