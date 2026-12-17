@extends('admin.layouts.app')

@section('title', 'Hero Section — LUMEN ATELIER Admin')
@section('page-kicker', 'Landing Page')
@section('page-title', 'Hero Section')

@section('content')
@php
    $highlights = old('highlights', $hero->highlights ?? []);
    if (empty($highlights)) {
        $highlights = [
            ['label' => 'Capture', 'value' => '150MP Medium'],
            ['label' => 'Motion', 'value' => '8K Cinema RAW'],
            ['label' => 'Studio', 'value' => 'Daylight Loft'],
        ];
    }
@endphp

<form action="{{ route('admin.hero.update', $hero) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    @csrf
    @method('PUT')

    <!-- Left Column: Editorial Copy, CTAs & Metadata Strip -->
    <div class="lg:col-span-7 space-y-8">
        <div class="bg-gallery rounded-2xl border border-sand p-7 sm:p-10 shadow-editorial space-y-7">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-5 border-b border-sand">
                <div>
                    <span class="text-[10px] uppercase tracking-[0.22em] text-bronze font-semibold block">Headline & Narrative</span>
                    <h2 class="font-serif text-3xl font-light text-ink mt-1">Editorial Typography</h2>
                </div>
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 text-[11px] uppercase tracking-[0.18em] text-bronze hover:text-ink font-semibold">
                    <span>Preview Home</span>
                    <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>

            <div>
                <label for="hero-eyebrow" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                    Eyebrow Tagline *
                </label>
                <input
                    type="text"
                    id="hero-eyebrow"
                    name="eyebrow"
                    value="{{ old('eyebrow', $hero->eyebrow) }}"
                    required
                    maxlength="120"
                    placeholder="Commercial Photography & Film Studio"
                    class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2.5 text-sm text-ink transition-colors outline-none"
                />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-7">
                <div>
                    <label for="hero-heading" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                        Main Heading *
                    </label>
                    <input
                        type="text"
                        id="hero-heading"
                        name="heading"
                        value="{{ old('heading', $hero->heading) }}"
                        required
                        maxlength="180"
                        placeholder="Visual Stories Crafted in"
                        class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2.5 text-sm text-ink transition-colors outline-none"
                    />
                </div>

                <div>
                    <label for="hero-highlight" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                        Italic Bronze Highlight
                    </label>
                    <input
                        type="text"
                        id="hero-highlight"
                        name="heading_highlight"
                        value="{{ old('heading_highlight', $hero->heading_highlight) }}"
                        maxlength="120"
                        placeholder="Pure Light."
                        class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2.5 text-sm text-ink transition-colors outline-none"
                    />
                </div>
            </div>

            <div>
                <label for="hero-description" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                    Introductory Paragraph *
                </label>
                <textarea
                    id="hero-description"
                    name="description"
                    rows="3"
                    required
                    maxlength="600"
                    placeholder="A fine-art commercial production house..."
                    class="w-full bg-alabaster rounded-xl border border-sand focus:border-ink p-4 text-sm text-ink transition-colors outline-none resize-none"
                >{{ old('description', $hero->description) }}</textarea>
            </div>

            <!-- Dual CTAs -->
            <div class="pt-4 border-t border-sand space-y-5">
                <p class="text-[10px] uppercase tracking-[0.22em] text-bronze font-semibold">Call-to-Action Buttons</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="primary-cta-text" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">Primary Button Label *</label>
                        <input
                            type="text"
                            id="primary-cta-text"
                            name="primary_cta_text"
                            value="{{ old('primary_cta_text', $hero->primary_cta_text) }}"
                            required
                            maxlength="60"
                            class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2 text-sm text-ink transition-colors outline-none"
                        />
                    </div>
                    <div>
                        <label for="primary-cta-link" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">Primary Button Link *</label>
                        <input
                            type="text"
                            id="primary-cta-link"
                            name="primary_cta_link"
                            value="{{ old('primary_cta_link', $hero->primary_cta_link) }}"
                            required
                            maxlength="255"
                            class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2 text-sm text-ink transition-colors outline-none"
                        />
                    </div>
                    <div>
                        <label for="secondary-cta-text" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">Secondary Link Label *</label>
                        <input
                            type="text"
                            id="secondary-cta-text"
                            name="secondary_cta_text"
                            value="{{ old('secondary_cta_text', $hero->secondary_cta_text) }}"
                            required
                            maxlength="60"
                            class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2 text-sm text-ink transition-colors outline-none"
                        />
                    </div>
                    <div>
                        <label for="secondary-cta-link" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">Secondary Link Target *</label>
                        <input
                            type="text"
                            id="secondary-cta-link"
                            name="secondary_cta_link"
                            value="{{ old('secondary_cta_link', $hero->secondary_cta_link) }}"
                            required
                            maxlength="255"
                            class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2 text-sm text-ink transition-colors outline-none"
                        />
                    </div>
                </div>
            </div>
        </div>

        <!-- Monograph Metadata Strip -->
        <div class="bg-gallery rounded-2xl border border-sand p-7 sm:p-10 shadow-editorial space-y-5">
            <div class="flex items-center justify-between pb-4 border-b border-sand">
                <div>
                    <span class="text-[10px] uppercase tracking-[0.22em] text-bronze font-semibold block">Specifications Strip</span>
                    <h3 class="font-serif text-2xl font-light text-ink mt-0.5">Monograph Highlights</h3>
                </div>
                <button
                    type="button"
                    id="add-hero-highlight-btn"
                    class="inline-flex items-center gap-1.5 text-[11px] uppercase tracking-[0.16em] text-bronze hover:text-ink font-semibold"
                >
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Add Item</span>
                </button>
            </div>

            <div id="hero-highlights-repeater" class="space-y-4">
                @foreach ($highlights as $index => $item)
                    <div class="hero-highlight-row grid grid-cols-1 sm:grid-cols-11 gap-3 items-end">
                        <div class="sm:col-span-4">
                            <label class="block text-[10px] uppercase tracking-[0.18em] text-graphite mb-1">Label</label>
                            <input
                                type="text"
                                name="highlights[{{ $index }}][label]"
                                value="{{ $item['label'] ?? '' }}"
                                maxlength="40"
                                placeholder="Capture"
                                class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2 text-sm text-ink outline-none"
                            />
                        </div>
                        <div class="sm:col-span-6">
                            <label class="block text-[10px] uppercase tracking-[0.18em] text-graphite mb-1">Value</label>
                            <input
                                type="text"
                                name="highlights[{{ $index }}][value]"
                                value="{{ $item['value'] ?? '' }}"
                                maxlength="60"
                                placeholder="150MP Medium"
                                class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2 text-sm text-ink outline-none"
                            />
                        </div>
                        <div class="sm:col-span-1 flex justify-end">
                            <button
                                type="button"
                                class="remove-highlight-btn p-2 rounded-full bg-stone border border-sand hover:border-ink text-graphite hover:text-ink transition-colors"
                                aria-label="Remove highlight"
                            >
                                <i data-lucide="x" class="w-3.5 h-3.5"></i>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Right Column: Showcase Photographs & Floating Labels -->
    <div class="lg:col-span-5 space-y-8">
        <!-- Primary Matted Photo -->
        <div class="bg-gallery rounded-2xl border border-sand p-7 sm:p-8 shadow-editorial space-y-5">
            <div class="pb-4 border-b border-sand">
                <span class="text-[10px] uppercase tracking-[0.22em] text-bronze font-semibold block">Showcase Media</span>
                <h3 class="font-serif text-2xl font-light text-ink mt-0.5">Primary Studio Photo</h3>
            </div>

            <div class="p-3 rounded-2xl bg-alabaster border border-sand">
                <div class="overflow-hidden rounded-xl aspect-[4/3] bg-stone">
                    <img
                        id="primary-hero-preview"
                        src="{{ $hero->primaryImageUrl() }}"
                        alt="{{ $hero->primary_image_alt ?? 'Primary Hero Photograph' }}"
                        class="w-full h-full object-cover"
                    />
                </div>
            </div>

            <div class="upload-image space-y-2.5">
                <label for="primary-image-input" class="block text-[11px] uppercase tracking-[0.18em] text-graphite">
                    Upload Replacement Image (Auto-converted to WebP)
                </label>
                <input
                    type="file"
                    id="primary-image-input"
                    data-name="primary_image"
                    data-size="1600"
                    data-image-preview="primary-hero-preview"
                    accept="image/*"
                    class="block w-full text-xs text-graphite file:mr-4 file:py-2 file:px-4 file:rounded-full file:border file:border-sand file:text-[11px] file:uppercase file:tracking-[0.16em] file:bg-stone file:text-ink hover:file:border-ink"
                />
                <p data-webp-status="primary_image" class="hidden text-[11px] text-bronze font-medium"></p>
                @if ($hero->hasCustomPrimaryImage())
                    <label class="inline-flex items-center gap-2 text-xs text-graphite cursor-pointer pt-1">
                        <input type="checkbox" name="reset_primary_image" value="1" class="accent-ink rounded border-sandDark" />
                        <span>Reset to default photograph</span>
                    </label>
                @endif
            </div>

            <div>
                <label for="primary-image-alt" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                    Primary Image Alt Text
                </label>
                <input
                    type="text"
                    id="primary-image-alt"
                    name="primary_image_alt"
                    value="{{ old('primary_image_alt', $hero->primary_image_alt) }}"
                    maxlength="180"
                    class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2 text-sm text-ink outline-none"
                />
            </div>

            <div>
                <label for="hero-badge-text" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                    Floating Studio Badge
                </label>
                <input
                    type="text"
                    id="hero-badge-text"
                    name="badge_text"
                    value="{{ old('badge_text', $hero->badge_text) }}"
                    maxlength="80"
                    placeholder="Selected Works 2026"
                    class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2 text-sm text-ink outline-none"
                />
            </div>
        </div>

        <!-- Secondary Overlapping Frame -->
        <div class="bg-gallery rounded-2xl border border-sand p-7 sm:p-8 shadow-editorial space-y-5">
            <div class="pb-4 border-b border-sand">
                <span class="text-[10px] uppercase tracking-[0.22em] text-bronze font-semibold block">Inset Card</span>
                <h3 class="font-serif text-2xl font-light text-ink mt-0.5">Secondary Matted Frame</h3>
            </div>

            <div class="p-2.5 rounded-2xl bg-alabaster border border-sand max-w-[240px]">
                <div class="overflow-hidden rounded-xl aspect-[4/3] bg-stone">
                    <img
                        id="secondary-hero-preview"
                        src="{{ $hero->secondaryImageUrl() }}"
                        alt="{{ $hero->secondary_image_alt ?? 'Secondary Hero Photograph' }}"
                        class="w-full h-full object-cover"
                    />
                </div>
            </div>

            <div class="upload-image space-y-2.5">
                <label for="secondary-image-input" class="block text-[11px] uppercase tracking-[0.18em] text-graphite">
                    Upload Replacement Image (Auto-converted to WebP)
                </label>
                <input
                    type="file"
                    id="secondary-image-input"
                    data-name="secondary_image"
                    data-size="1080"
                    data-image-preview="secondary-hero-preview"
                    accept="image/*"
                    class="block w-full text-xs text-graphite file:mr-4 file:py-2 file:px-4 file:rounded-full file:border file:border-sand file:text-[11px] file:uppercase file:tracking-[0.16em] file:bg-stone file:text-ink hover:file:border-ink"
                />
                <p data-webp-status="secondary_image" class="hidden text-[11px] text-bronze font-medium"></p>
                @if ($hero->hasCustomSecondaryImage())
                    <label class="inline-flex items-center gap-2 text-xs text-graphite cursor-pointer pt-1">
                        <input type="checkbox" name="reset_secondary_image" value="1" class="accent-ink rounded border-sandDark" />
                        <span>Reset to default photograph</span>
                    </label>
                @endif
            </div>

            <div>
                <label for="secondary-image-alt" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                    Secondary Image Alt Text
                </label>
                <input
                    type="text"
                    id="secondary-image-alt"
                    name="secondary_image_alt"
                    value="{{ old('secondary_image_alt', $hero->secondary_image_alt) }}"
                    maxlength="180"
                    class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2 text-sm text-ink outline-none"
                />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="secondary-label" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                        Frame Label
                    </label>
                    <input
                        type="text"
                        id="secondary-label"
                        name="secondary_label"
                        value="{{ old('secondary_label', $hero->secondary_label) }}"
                        maxlength="80"
                        placeholder="Still Life No. 14"
                        class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2 text-sm text-ink outline-none"
                    />
                </div>

                <div>
                    <label for="secondary-caption" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                        Client / Caption
                    </label>
                    <input
                        type="text"
                        id="secondary-caption"
                        name="secondary_caption"
                        value="{{ old('secondary_caption', $hero->secondary_caption) }}"
                        maxlength="80"
                        placeholder="Maison Sol"
                        class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2 text-sm text-ink outline-none"
                    />
                </div>
            </div>

            <button
                type="submit"
                class="w-full inline-flex items-center justify-center gap-3 px-8 py-4 rounded-full bg-ink hover:bg-bronze text-white text-xs uppercase tracking-[0.2em] font-medium transition-colors"
            >
                <span>Save Hero Section</span>
                <i data-lucide="check" class="w-4 h-4"></i>
            </button>
        </div>
    </div>
</form>
@endsection
