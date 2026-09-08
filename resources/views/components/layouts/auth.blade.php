<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $title ?? 'IndriHub - Marketplace & Inventory Management' }}</title>
    <link rel="icon" href="{{ asset('assets/images/indrihub_logo.svg') }}">
    @vite('resources/css/app.css')

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body class="bg-slate-100 font-['Inter'] antialiased text-slate-800">
    <div class="min-h-screen flex flex-col justify-center items-center p-4">
        {{ $slot }}
    </div>
</body>

</html>
