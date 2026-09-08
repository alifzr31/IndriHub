<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $title ?? 'Dashboard - IndriHub' }}</title>
    <link rel="icon" href="{{ asset('assets/images/indrihub_logo.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('styles')
</head>

<body
    class="bg-slate-50 font-['Inter'] antialiased text-slate-800 flex selection:bg-blue-100 selection:text-blue-900 transition-colors duration-150">

    <!-- Sidebar -->
    @if(!($hideSidebar ?? false))
        <x-sidebar />
    @endif

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden {{ ($hideSidebar ?? false) ? '' : 'lg:pl-64' }} transition-all duration-300">
        <!-- Topbar -->
        <x-topbar :hideSidebar="$hideSidebar ?? false" />

        <!-- Page Content -->
        <main class="flex-1 overflow-y-auto p-6 bg-slate-50">
            {{ $slot }}
        </main>
    </div>

    @stack('scripts')
</body>

</html>
