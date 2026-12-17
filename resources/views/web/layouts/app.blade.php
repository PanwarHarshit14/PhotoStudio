<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($contact?->name ? $contact->name . ' — Fine-Art Commercial Photography & Film Studio' : 'LUMEN ATELIER — Fine-Art Commercial Photography & Film Studio'))</title>
    @if (!empty($contact?->favicon))
        <link rel="icon" href="{{ $contact->favicon }}">
    @endif
    <!-- Google Fonts: Cormorant Garamond & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400;1,500&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-gallery text-ink antialiased selection:bg-bronze/20 selection:text-ink">
    <!-- Header Section -->
    <x-web.header-section />
    <!-- Content Section -->
    <main>
        @yield('content')
    </main>
    <!-- Footer Section -->    
    <x-web.footer-section />
    <!-- Scripts -->
    @stack('scripts')
</body>
</html>
