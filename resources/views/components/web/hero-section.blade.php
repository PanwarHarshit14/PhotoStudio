<!-- ================= 2. EDITORIAL MONOGRAPH HERO SECTION ================= -->
@php
    $defaults = \App\Models\Hero::defaultAttributes();
    $eyebrow = $hero?->eyebrow ?: $defaults['eyebrow'];
    $heading = $hero?->heading ?: $defaults['heading'];
    $headingHighlight = $hero !== null ? $hero->heading_highlight : $defaults['heading_highlight'];
    $description = $hero?->description ?: $defaults['description'];
    $primaryCtaText = $hero?->primary_cta_text ?: $defaults['primary_cta_text'];
    $primaryCtaLink = $hero?->primary_cta_link ?: $defaults['primary_cta_link'];
    $secondaryCtaText = $hero?->secondary_cta_text ?: $defaults['secondary_cta_text'];
    $secondaryCtaLink = $hero?->secondary_cta_link ?: $defaults['secondary_cta_link'];
    $highlights = !empty($hero?->highlights) ? $hero->highlights : $defaults['highlights'];
    $primaryImage = $hero ? $hero->primaryImageUrl() : $defaults['primary_image'];
    $primaryImageAlt = $hero?->primary_image_alt ?: $defaults['primary_image_alt'];
    $badgeText = $hero !== null ? $hero->badge_text : $defaults['badge_text'];
    $secondaryImage = $hero ? $hero->secondaryImageUrl() : $defaults['secondary_image'];
    $secondaryImageAlt = $hero?->secondary_image_alt ?: $defaults['secondary_image_alt'];
    $secondaryLabel = $hero !== null ? $hero->secondary_label : $defaults['secondary_label'];
    $secondaryCaption = $hero !== null ? $hero->secondary_caption : $defaults['secondary_caption'];
@endphp

<section class="bg-gallery pt-32 pb-20 sm:pt-40 sm:pb-28 lg:pt-44 lg:pb-32 overflow-hidden">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-14 items-center">
            
            <!-- Left Column (6 Cols): Editorial Typography & CTAs -->
            <div class="lg:col-span-6 space-y-8">
                <div data-gsap="hero-eyebrow" class="inline-flex items-center gap-3">
                    <span class="w-8 h-[1px] bg-bronze"></span>
                    <span class="text-[11px] uppercase tracking-[0.26em] text-bronze font-semibold">
                        {{ $eyebrow }}
                    </span>
                </div>

                <h1 data-gsap="hero-heading" class="font-serif text-5xl sm:text-6xl lg:text-[4.5rem] font-light leading-[1.06] tracking-tight text-ink">
                    {{ $heading }}
                    @if (!empty($headingHighlight))
                        <span class="italic font-normal text-bronze">{{ $headingHighlight }}</span>
                    @endif
                </h1>

                <p data-gsap="hero-copy" class="max-w-lg text-graphite text-base sm:text-lg font-light leading-relaxed">
                    {{ $description }}
                </p>

                <!-- Dual CTAs -->
                <div data-gsap="hero-cta" class="pt-2 flex flex-wrap items-center gap-7">
                    <a href="{{ $primaryCtaLink }}" class="inline-flex items-center gap-3 px-8 py-4 rounded-full bg-ink text-white hover:bg-bronze text-xs uppercase tracking-[0.2em] font-medium transition-all duration-300 shadow-editorial">
                        <span>{{ $primaryCtaText }}</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                    <a href="{{ $secondaryCtaLink }}" class="group inline-flex items-center gap-2 text-xs uppercase tracking-[0.22em] font-medium text-ink border-b border-ink pb-1 hover:text-bronze hover:border-bronze transition-colors">
                        <span>{{ $secondaryCtaText }}</span>
                        <i data-lucide="arrow-down-right" class="w-3.5 h-3.5 group-hover:translate-x-0.5 group-hover:translate-y-0.5 transition-transform"></i>
                    </a>
                </div>

                <!-- Subtle Monograph Metadata Strip -->
                @if (!empty($highlights))
                    @php
                        $highlightCount = count($highlights);
                        $highlightGridClass = match (true) {
                            $highlightCount >= 4 => 'grid-cols-2 sm:grid-cols-4 max-w-xl',
                            $highlightCount === 2 => 'grid-cols-2 max-w-md',
                            $highlightCount === 1 => 'grid-cols-1 max-w-xs',
                            default => 'grid-cols-3 max-w-md',
                        };
                    @endphp
                    <div data-gsap="hero-highlights" class="pt-10 mt-6 border-t border-sand grid {{ $highlightGridClass }} gap-4">
                        @foreach ($highlights as $index => $item)
                            <div class="{{ $index > 0 ? 'sm:border-l sm:border-sand sm:pl-4' : '' }} {{ $highlightCount <= 3 && $index > 0 ? 'border-l border-sand pl-4' : '' }}">
                                <p class="text-[10px] uppercase tracking-[0.2em] text-graphite">{{ $item['label'] ?? '' }}</p>
                                <p class="font-serif text-lg text-ink mt-0.5">{{ $item['value'] ?? '' }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Right Column (6 Cols): Asymmetric Curated Photographic Showcase -->
            <div class="lg:col-span-6 relative">
                <div class="relative flex justify-end">
                    <!-- Tall Primary Studio Photograph (Museum Matted) -->
                    <div data-gsap="hero-primary-frame" class="w-full sm:w-[82%] bg-white p-3 sm:p-4 rounded-2xl border border-sand shadow-editorial">
                        <div class="overflow-hidden rounded-xl aspect-[4/5] bg-stone">
                            <img 
                                src="{{ $primaryImage }}" 
                                alt="{{ $primaryImageAlt }}" 
                                class="w-full h-full object-cover hover:scale-105 transition-transform duration-700 ease-out"
                                onerror="this.src='https://placehold.co/900x1125/FAF9F6/9A7B4F?text=Lumen+Atelier'"
                            />
                        </div>
                    </div>

                    <!-- Floating Studio Badge -->
                    @if (!empty($badgeText))
                        <div data-gsap="hero-badge" class="hidden sm:flex items-center gap-2.5 absolute top-8 -left-2 lg:left-2 z-20 px-4 py-2.5 rounded-full bg-white/95 backdrop-blur-md border border-sand shadow-mat">
                            <span class="w-2 h-2 rounded-full bg-bronze"></span>
                            <span class="text-[10px] uppercase tracking-[0.24em] text-ink font-semibold">{{ $badgeText }}</span>
                        </div>
                    @endif

                    <!-- Secondary Overlapping Matted Frame -->
                    <div data-gsap="hero-secondary-frame" class="hidden sm:block absolute -bottom-10 left-0 w-56 lg:w-64 z-20 bg-white p-2.5 rounded-2xl border border-sand shadow-mat">
                        <div class="overflow-hidden rounded-xl aspect-[4/3] bg-stone">
                            <img 
                                src="{{ $secondaryImage }}" 
                                alt="{{ $secondaryImageAlt }}" 
                                class="w-full h-full object-cover hover:scale-105 transition-transform duration-700"
                                onerror="this.src='https://placehold.co/600x450/F4F2EE/9A7B4F?text=Product+Study'"
                            />
                        </div>
                        @if (!empty($secondaryLabel) || !empty($secondaryCaption))
                            <div class="pt-2.5 px-1.5 flex items-center justify-between">
                                <span class="text-[10px] uppercase tracking-[0.18em] text-bronze font-medium">{{ $secondaryLabel }}</span>
                                <span class="font-serif italic text-xs text-graphite">{{ $secondaryCaption }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
