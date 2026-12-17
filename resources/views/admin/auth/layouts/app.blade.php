<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Sign In — LUMEN ATELIER')</title>

    <!-- Google Fonts: Cormorant Garamond & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400;1,500&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-alabaster text-ink antialiased selection:bg-bronze/20 selection:text-ink min-h-screen flex flex-col">

    <main class="flex-1 flex flex-col justify-between p-6 sm:p-10">
        <!-- Header -->
        <div class="w-full max-w-5xl mx-auto flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex flex-col group focus:outline-none">
                <span class="font-serif text-xl tracking-[0.2em] font-medium text-ink group-hover:text-bronze transition-colors">LUMEN ATELIER</span>
                <span class="text-[9px] uppercase tracking-[0.28em] text-graphite">Admin Console</span>
            </a>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-[11px] uppercase tracking-[0.2em] text-graphite hover:text-ink transition-colors">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Back to Studio</span>
            </a>
        </div>

        <!-- Centered Auth Form Card -->
        <div class="w-full max-w-md mx-auto my-auto py-8">
            <div class="bg-white rounded-2xl border border-sand p-8 sm:p-10 shadow-editorial">
                @if (session('success'))
                    <div class="mb-6 p-4 rounded-xl bg-alabaster border border-bronze/40 flex items-start gap-3">
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-bronze shrink-0 mt-0.5"></i>
                        <p class="text-xs text-ink leading-relaxed">{{ session('success') }}</p>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 p-4 rounded-xl bg-stone border border-ink/20 flex items-start gap-3">
                        <i data-lucide="alert-circle" class="w-4 h-4 text-ink shrink-0 mt-0.5"></i>
                        <div class="space-y-1 text-xs text-ink">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>

        <footer class="text-center text-[11px] uppercase tracking-[0.18em] text-graphite">
            © {{ date('Y') }} Lumen Atelier • Restricted Access
        </footer>
    </main>

</body>
</html>
