<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Console — LUMEN ATELIER')</title>

    <!-- Google Fonts: Cormorant Garamond & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400;1,500&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-alabaster text-ink antialiased selection:bg-bronze/20 selection:text-ink min-h-screen">
    @php
        $currentAdmin = Auth::guard('admin')->user();
    @endphp

    <div class="min-h-screen flex">
        <!-- Mobile Sidebar Backdrop -->
        <div id="admin-sidebar-backdrop" class="fixed inset-0 z-40 bg-ink/30 backdrop-blur-xs hidden lg:hidden"></div>

        <!-- Sidebar -->
        <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 w-72 bg-gallery border-r border-sand flex flex-col justify-between -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-out">
            <div>
                <!-- Brand -->
                <div class="h-20 px-7 border-b border-sand flex items-center justify-between">
                    <a href="{{ route('admin.dashboard') }}" class="flex flex-col group focus:outline-none">
                        <span class="font-serif text-xl tracking-[0.22em] font-medium text-ink group-hover:text-bronze transition-colors">
                            LUMEN ATELIER
                        </span>
                        <span class="text-[9px] uppercase tracking-[0.3em] text-graphite -mt-0.5">
                            Studio Admin
                        </span>
                    </a>
                    <button id="admin-sidebar-close" aria-label="Close sidebar" class="lg:hidden p-2 rounded-full bg-stone border border-sand text-ink">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>

                <!-- Navigation -->
                <nav class="p-5 space-y-1.5">
                    <p class="px-3 pb-2 text-[10px] uppercase tracking-[0.22em] text-bronze font-semibold">
                        Workspace
                    </p>

                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-xl text-xs uppercase tracking-[0.16em] font-medium transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-ink text-white' : 'text-graphite hover:bg-stone hover:text-ink' }}">
                        <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('admin.hero.index') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-xl text-xs uppercase tracking-[0.16em] font-medium transition-colors {{ request()->routeIs('admin.hero.*') ? 'bg-ink text-white' : 'text-graphite hover:bg-stone hover:text-ink' }}">
                        <i data-lucide="sparkles" class="w-4 h-4"></i>
                        <span>Hero Section</span>
                    </a>

                    <a href="{{ route('admin.about.index') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-xl text-xs uppercase tracking-[0.16em] font-medium transition-colors {{ request()->routeIs('admin.about.*') ? 'bg-ink text-white' : 'text-graphite hover:bg-stone hover:text-ink' }}">
                        <i data-lucide="book-open" class="w-4 h-4"></i>
                        <span>About Section</span>
                    </a>

                    <a href="{{ route('admin.service.index') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-xl text-xs uppercase tracking-[0.16em] font-medium transition-colors {{ request()->routeIs('admin.service.*') ? 'bg-ink text-white' : 'text-graphite hover:bg-stone hover:text-ink' }}">
                        <i data-lucide="camera" class="w-4 h-4"></i>
                        <span>Services</span>
                    </a>

                    <a href="{{ route('admin.gallery.index') }}"
                       class="flex items-center justify-between px-4 py-3 rounded-xl text-xs uppercase tracking-[0.16em] font-medium transition-colors {{ request()->routeIs('admin.gallery.*') ? 'bg-ink text-white' : 'text-graphite hover:bg-stone hover:text-ink' }}">
                        <span class="inline-flex items-center gap-3">
                            <i data-lucide="images" class="w-4 h-4"></i>
                            <span>Gallery</span>
                        </span>
                        <span class="text-[10px] px-2 py-0.5 rounded-full {{ request()->routeIs('admin.gallery.*') ? 'bg-white/20 text-white' : 'bg-stone text-ink border border-sand' }}">
                            {{ \App\Models\Gallery::count() }}
                        </span>
                    </a>

                    <a href="{{ route('admin.enquiry.index') }}"
                       class="flex items-center justify-between px-4 py-3 rounded-xl text-xs uppercase tracking-[0.16em] font-medium transition-colors {{ request()->routeIs('admin.enquiry.*') ? 'bg-ink text-white' : 'text-graphite hover:bg-stone hover:text-ink' }}">
                        <span class="inline-flex items-center gap-3">
                            <i data-lucide="inbox" class="w-4 h-4"></i>
                            <span>Enquiries</span>
                        </span>
                        <span class="text-[10px] px-2 py-0.5 rounded-full {{ request()->routeIs('admin.enquiry.*') ? 'bg-white/20 text-white' : 'bg-stone text-ink border border-sand' }}">
                            {{ \App\Models\Enquiry::count() }}
                        </span>
                    </a>
                </nav>
            </div>

            <!-- Admin Footer Card -->
            <div class="p-5 border-t border-sand">
                <div class="flex items-center gap-3 px-3 py-2.5 rounded-xl bg-alabaster border border-sand">
                    <div class="w-9 h-9 rounded-full bg-ink text-white flex items-center justify-center font-serif text-base shrink-0">
                        {{ strtoupper(substr($currentAdmin?->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-medium text-ink truncate">{{ $currentAdmin?->name ?? 'Administrator' }}</p>
                        <p class="text-[11px] text-graphite truncate">{{ $currentAdmin?->email ?? $currentAdmin?->username }}</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content Column -->
        <div class="flex-1 lg:pl-72 flex flex-col min-w-0">
            <!-- Top Bar -->
            <header class="sticky top-0 z-30 h-20 bg-white/85 backdrop-blur-md border-b border-sand px-5 sm:px-8 lg:px-10 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <button id="admin-sidebar-toggle" aria-label="Open sidebar" class="lg:hidden p-2.5 rounded-full bg-stone border border-sand text-ink hover:border-bronze transition-colors">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <div>
                        <p class="text-[10px] uppercase tracking-[0.22em] text-bronze font-semibold">@yield('page-kicker', 'Admin Console')</p>
                        <h1 class="font-serif text-2xl sm:text-3xl font-light text-ink leading-tight">@yield('page-title', 'Dashboard')</h1>
                    </div>
                </div>

                <div class="relative" id="admin-profile-dropdown">
                    <button
                        type="button"
                        id="admin-profile-dropdown-btn"
                        aria-haspopup="true"
                        aria-expanded="false"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-stone border border-sand hover:border-bronze text-[11px] uppercase tracking-[0.18em] font-medium text-ink transition-colors"
                    >
                        <i data-lucide="user" class="w-3.5 h-3.5 text-bronze"></i>
                        <span>{{ $currentAdmin?->username ?? 'Admin' }}</span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-graphite"></i>
                    </button>

                    <div
                        id="admin-profile-dropdown-menu"
                        role="menu"
                        class="hidden absolute right-0 mt-2.5 w-56 bg-white rounded-2xl border border-sand shadow-editorial py-2 z-50"
                    >
                        <div class="px-4 py-2.5 border-b border-sand">
                            <p class="text-xs font-medium text-ink truncate">{{ $currentAdmin?->name ?? 'Administrator' }}</p>
                            <p class="text-[11px] text-graphite truncate">{{ $currentAdmin?->email ?? $currentAdmin?->username }}</p>
                        </div>

                        <div class="py-1.5 px-1.5 space-y-0.5">
                            <a
                                href="{{ route('admin.profile') }}"
                                role="menuitem"
                                class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs uppercase tracking-[0.15em] font-medium transition-colors {{ request()->routeIs('admin.profile') ? 'bg-alabaster text-bronze' : 'text-ink hover:bg-alabaster' }}"
                            >
                                <i data-lucide="user-cog" class="w-3.5 h-3.5 text-bronze"></i>
                                <span>Profile</span>
                            </a>

                            <a
                                href="{{ route('admin.contact.index') }}"
                                role="menuitem"
                                class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs uppercase tracking-[0.15em] font-medium transition-colors {{ request()->routeIs('admin.contact.*') ? 'bg-alabaster text-bronze' : 'text-ink hover:bg-alabaster' }}"
                            >
                                <i data-lucide="sliders-horizontal" class="w-3.5 h-3.5 text-bronze"></i>
                                <span>Settings</span>
                            </a>
                        </div>

                        <div class="pt-1.5 mt-1 border-t border-sand px-1.5">
                            <a
                                href="{{ route('admin.logout') }}"
                                role="menuitem"
                                class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs uppercase tracking-[0.15em] font-medium text-ink hover:bg-stone transition-colors"
                            >
                                <i data-lucide="log-out" class="w-3.5 h-3.5 text-graphite"></i>
                                <span>Logout</span>
                            </a>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Body -->
            <main class="flex-1 p-5 sm:p-8 lg:p-10 max-w-7xl w-full mx-auto space-y-6">
                @if (session('success'))
                    <div class="p-4 rounded-xl bg-white border border-bronze/50 shadow-editorial flex items-start gap-3">
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-bronze shrink-0 mt-0.5"></i>
                        <p class="text-xs sm:text-sm text-ink">{{ session('success') }}</p>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="p-4 rounded-xl bg-white border border-ink/25 shadow-editorial flex items-start gap-3">
                        <i data-lucide="alert-circle" class="w-4 h-4 text-ink shrink-0 mt-0.5"></i>
                        <div class="space-y-1 text-xs sm:text-sm text-ink">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
