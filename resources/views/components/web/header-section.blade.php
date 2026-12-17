<header id="navbar" class="fixed top-0 left-0 right-0 z-50 bg-white/85 backdrop-blur-md border-b border-sand transition-all duration-300">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10 h-20 flex items-center justify-between">
        
        <!-- Minimal Serif Brand Mark -->
        <a href="{{ route('home') }}" class="flex flex-col group focus:outline-none">
            @if (!empty($contact?->logo))
                <img src="{{ $contact->logo }}" alt="{{ $contact->name ?? 'LUMEN ATELIER' }}" class="h-9 sm:h-10 w-auto object-contain" />
            @else
                <span class="font-serif text-xl sm:text-2xl tracking-[0.22em] font-medium text-ink group-hover:text-bronze transition-colors">
                    LUMEN ATELIER
                </span>
                <span class="text-[9px] uppercase tracking-[0.3em] text-graphite -mt-0.5">
                    Photography & Film
                </span>
            @endif
        </a>

        <!-- Center Navigation Links -->
        <nav class="hidden md:flex items-center space-x-10 text-xs uppercase tracking-[0.2em] font-medium text-graphite">
            <a href="{{ request()->routeIs('home') ? '#about' : route('home') . '#about' }}" class="hover:text-ink transition-colors py-2">About</a>
            <a href="{{ request()->routeIs('home') ? '#collection' : route('home') . '#collection' }}" class="hover:text-ink transition-colors py-2">Collection</a>
            <a href="{{ request()->routeIs('home') ? '#services' : route('home') . '#services' }}" class="hover:text-ink transition-colors py-2">Services</a>
            <a href="{{ request()->routeIs('home') ? '#contact' : route('home') . '#contact' }}" class="hover:text-ink transition-colors py-2">Contact</a>
        </nav>

        <!-- Right Charcoal Pill CTA & Mobile Toggle -->
        <div class="flex items-center gap-3">
            <a href="{{ request()->routeIs('home') ? '#contact' : route('home') . '#contact' }}" class="hidden sm:inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-ink text-white hover:bg-bronze text-[11px] uppercase tracking-[0.2em] font-medium transition-all duration-300">
                <span>Book a Shoot</span>
                <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
            </a>

            <button id="mobile-menu-btn" aria-label="Toggle Navigation" class="md:hidden p-2.5 rounded-full bg-stone border border-sand text-ink hover:border-bronze transition-colors">
                <i data-lucide="menu" class="w-5 h-5"></i>
            </button>
        </div>
    </div>

    <!-- Mobile Menu Drawer -->
    <div id="mobile-menu" class="hidden md:hidden bg-alabaster border-b border-sand px-6 py-6 space-y-5">
        <div class="flex flex-col space-y-3 text-xs uppercase tracking-[0.22em] text-graphite font-medium">
            <a href="{{ request()->routeIs('home') ? '#about' : route('home') . '#about' }}" class="mobile-nav-link py-2.5 hover:text-ink border-b border-sand/70 transition-colors">About</a>
            <a href="{{ request()->routeIs('home') ? '#collection' : route('home') . '#collection' }}" class="mobile-nav-link py-2.5 hover:text-ink border-b border-sand/70 transition-colors">Collection</a>
            <a href="{{ request()->routeIs('home') ? '#services' : route('home') . '#services' }}" class="mobile-nav-link py-2.5 hover:text-ink border-b border-sand/70 transition-colors">Services</a>
            <a href="{{ request()->routeIs('home') ? '#contact' : route('home') . '#contact' }}" class="mobile-nav-link py-2.5 hover:text-ink transition-colors">Contact</a>
        </div>
        <a href="{{ request()->routeIs('home') ? '#contact' : route('home') . '#contact' }}" class="mobile-nav-link w-full inline-flex items-center justify-center gap-2 py-3.5 rounded-full bg-ink text-white text-xs uppercase tracking-[0.2em] font-medium">
            <span>Book a Shoot</span>
            <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
        </a>
    </div>
</header>
