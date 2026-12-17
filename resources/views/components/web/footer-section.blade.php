<footer class="bg-gallery border-t border-sand py-12">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10 flex flex-col sm:flex-row items-center justify-between gap-6">
        <a href="{{ route('home') }}" class="font-serif text-lg tracking-[0.22em] text-ink font-medium inline-flex items-center">
            @if (!empty($contact?->logo))
                <img src="{{ $contact->logo }}" alt="{{ $contact->name ?? 'LUMEN ATELIER' }}" class="h-8 w-auto object-contain" />
            @else
                LUMEN ATELIER
            @endif
        </a>
        
        <div class="flex items-center gap-7 text-[11px] uppercase tracking-[0.2em] text-graphite">
            <a href="{{ request()->routeIs('home') ? '#about' : route('home') . '#about' }}" class="hover:text-ink transition-colors">About</a>
            <a href="{{ request()->routeIs('home') ? '#collection' : route('home') . '#collection' }}" class="hover:text-ink transition-colors">Collection</a>
            <a href="{{ request()->routeIs('home') ? '#services' : route('home') . '#services' }}" class="hover:text-ink transition-colors">Services</a>
            <a href="{{ request()->routeIs('home') ? '#contact' : route('home') . '#contact' }}" class="hover:text-ink transition-colors">Contact</a>
        </div>

        <p class="text-xs text-graphite">© 2026 Lumen Atelier. All rights reserved.</p>
    </div>
</footer>
