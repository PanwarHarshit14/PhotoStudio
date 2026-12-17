@php
    $isAdminSignedIn = request()->hasSession() && \Illuminate\Support\Facades\Auth::guard('admin')->check();
@endphp

@extends($isAdminSignedIn ? 'admin.layouts.app' : 'admin.auth.layouts.app')

@section('title', '404 — Admin Route Not Found — LUMEN ATELIER')
@section('page-kicker', 'System Notice')
@section('page-title', 'Page Not Found')

@section('content')
@if ($isAdminSignedIn)
    <section class="bg-gallery rounded-2xl border border-sand p-8 sm:p-12 shadow-editorial max-w-3xl mx-auto text-center space-y-6">
        <div class="inline-flex items-center gap-3">
            <span class="w-8 h-[1px] bg-bronze"></span>
            <span class="text-[11px] uppercase tracking-[0.24em] text-bronze font-semibold">Error 404 • Admin Console</span>
            <span class="w-8 h-[1px] bg-bronze"></span>
        </div>

        <p class="font-serif text-7xl sm:text-8xl font-light text-ink leading-none">404</p>

        <div class="space-y-2 max-w-lg mx-auto">
            <h2 class="font-serif text-3xl sm:text-4xl font-light text-ink">
                Admin Resource <span class="italic font-normal text-bronze">Not Found.</span>
            </h2>
            <p class="text-xs sm:text-sm text-graphite font-light leading-relaxed">
                The requested admin endpoint or record no longer exists or has been removed from the studio database.
            </p>
        </div>

        <div class="pt-3 flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('admin.dashboard') }}"
               class="inline-flex items-center gap-2.5 px-7 py-3.5 rounded-full bg-ink hover:bg-bronze text-white text-xs uppercase tracking-[0.2em] font-medium transition-colors">
                <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                <span>Return to Dashboard</span>
            </a>

            <a href="{{ route('admin.gallery.index') }}"
               class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-full bg-stone border border-sand hover:border-ink text-ink text-xs uppercase tracking-[0.18em] font-medium transition-colors">
                <i data-lucide="images" class="w-4 h-4 text-bronze"></i>
                <span>Gallery Archive</span>
            </a>

            <a href="{{ route('admin.enquiry.index') }}"
               class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-full bg-stone border border-sand hover:border-ink text-ink text-xs uppercase tracking-[0.18em] font-medium transition-colors">
                <i data-lucide="inbox" class="w-4 h-4 text-bronze"></i>
                <span>Enquiries</span>
            </a>
        </div>
    </section>
@else
    <div class="text-center space-y-6">
        <div class="space-y-2">
            <span class="text-[10px] uppercase tracking-[0.24em] text-bronze font-semibold block">Error 404 • Admin Console</span>
            <p class="font-serif text-7xl font-light text-ink leading-none">404</p>
            <h1 class="font-serif text-3xl font-light text-ink pt-2">
                Admin Page <span class="italic font-normal text-bronze">Not Found.</span>
            </h1>
            <p class="text-xs text-graphite font-light leading-relaxed max-w-sm mx-auto">
                The admin URL you tried to open does not exist. Sign in to access the studio workspace or return to the public site.
            </p>
        </div>

        <div class="space-y-3 pt-2">
            <a href="{{ route('admin.login') }}"
               class="w-full inline-flex items-center justify-center gap-3 px-8 py-4 rounded-full bg-ink hover:bg-bronze text-white text-xs uppercase tracking-[0.2em] font-medium transition-all duration-300">
                <span>Admin Sign In</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>

            <a href="{{ route('home') }}"
               class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-stone border border-sand hover:border-ink text-ink text-[11px] uppercase tracking-[0.18em] font-medium transition-colors">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Back to Studio</span>
            </a>
        </div>
    </div>
@endif
@endsection
