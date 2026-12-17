@php
    $contact = $contact ?? (\Illuminate\Support\Facades\Schema::hasTable('contacts') ? \App\Models\Contact::first() : null);
@endphp

@extends('web.layouts.app')

@section('title', '404 — Page Not Found — ' . ($contact?->name ?: 'LUMEN ATELIER'))

@section('content')
<section class="bg-gallery pt-36 pb-24 sm:pt-44 sm:pb-32 min-h-[78vh] flex items-center">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
            <!-- Left Column: Editorial Copy -->
            <div class="lg:col-span-7 space-y-7">
                <div class="inline-flex items-center gap-3">
                    <span class="w-8 h-[1px] bg-bronze"></span>
                    <span class="text-[11px] uppercase tracking-[0.26em] text-bronze font-semibold">
                        Error 404 • Archive Missing
                    </span>
                </div>

                <h1 class="font-serif text-5xl sm:text-6xl lg:text-[4.5rem] font-light leading-[1.06] tracking-tight text-ink">
                    This Frame Is <span class="italic font-normal text-bronze">Off-Canvas.</span>
                </h1>

                <p class="max-w-xl text-graphite text-base sm:text-lg font-light leading-relaxed">
                    The studio page or gallery exhibition you requested could not be found. It may have been archived, renamed, or moved to another collection.
                </p>

                <div class="pt-2 flex flex-wrap items-center gap-6">
                    <a href="{{ route('home') }}"
                       class="inline-flex items-center gap-3 px-8 py-4 rounded-full bg-ink text-white hover:bg-bronze text-xs uppercase tracking-[0.2em] font-medium transition-all duration-300 shadow-editorial">
                        <i data-lucide="arrow-left" class="w-4 h-4"></i>
                        <span>Return to Studio</span>
                    </a>

                    <a href="{{ route('home') }}#collection"
                       class="inline-flex items-center gap-2 text-xs uppercase tracking-[0.22em] font-medium text-ink border-b border-ink pb-1 hover:text-bronze hover:border-bronze transition-colors">
                        <span>Explore Collection</span>
                        <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
            </div>

            <!-- Right Column: Museum-Matted 404 Plate -->
            <div class="lg:col-span-5">
                <div class="bg-alabaster p-4 sm:p-5 rounded-2xl border border-sand shadow-editorial">
                    <div class="rounded-xl bg-white border border-sand px-8 py-16 text-center space-y-4">
                        <span class="text-[10px] uppercase tracking-[0.3em] text-bronze font-semibold block">Monograph Plate</span>
                        <p class="font-serif text-7xl sm:text-8xl font-light text-ink leading-none">404</p>
                        <p class="font-serif italic text-xl text-graphite">Unlisted Exposure</p>
                        <div class="pt-4 border-t border-sand max-w-xs mx-auto flex items-center justify-between text-[10px] uppercase tracking-[0.2em] text-graphite">
                            <span>Status</span>
                            <span class="text-ink font-medium">Not Found</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
