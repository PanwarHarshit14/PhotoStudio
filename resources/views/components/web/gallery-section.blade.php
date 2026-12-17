<section id="collection" class="bg-gallery py-24 sm:py-32 border-t border-sand">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">
        
        <!-- Section Header -->
        <div data-gsap="gallery-header" class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
            <div class="space-y-3">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-[1px] bg-bronze"></span>
                    <span class="text-[11px] uppercase tracking-[0.25em] text-bronze font-semibold">02 / Collection & Archive</span>
                </div>
                <h2 class="font-serif text-4xl sm:text-5xl font-light text-ink">
                    Curated <span class="italic font-normal text-bronze">Photo Gallery</span>
                </h2>
            </div>
            <p class="text-graphite text-sm max-w-md font-light leading-relaxed">
                Browse our recent commissions across every discipline. Select any work to open the matted gallery lightbox with full technical notes.
            </p>
        </div>

        <!-- Sticky Minimalist Service Category Filter Bar -->
        <div class="sticky top-20 z-30 py-4 mb-10 bg-white/90 backdrop-blur-md border-y border-sand">
            <div class="flex items-center justify-between gap-4 overflow-x-auto no-scrollbar">
                <div id="gallery-filters" class="flex items-center gap-2.5">
                    <button
                        type="button"
                        data-filter="all"
                        class="filter-btn active px-5 py-2 rounded-full text-[11px] uppercase tracking-[0.18em] font-medium transition-all duration-300 bg-ink text-white border border-ink hover:text-white whitespace-nowrap"
                    >
                        All
                    </button>
                    @foreach ($categories as $category)
                        @php
                            $filterKey = $category->id ? (string) $category->id : $category->title;
                        @endphp
                        <button
                            type="button"
                            data-filter="{{ $filterKey }}"
                            class="filter-btn px-5 py-2 rounded-full text-[11px] uppercase tracking-[0.18em] font-medium transition-all duration-300 bg-stone text-graphite border border-sand hover:border-bronze hover:text-ink whitespace-nowrap"
                        >
                            {{ $category->title }}
                        </button>
                    @endforeach
                </div>

                <div class="hidden lg:flex items-center gap-2 text-[11px] uppercase tracking-[0.18em] text-graphite shrink-0">
                    <i data-lucide="maximize-2" class="w-3.5 h-3.5 text-bronze"></i>
                    <span>Click to Inspect</span>
                </div>
            </div>
        </div>

        @if ($galleries->isEmpty())
            <div class="rounded-2xl border border-sand bg-alabaster p-12 text-center space-y-2">
                <h3 class="font-serif text-2xl text-ink font-light">Gallery Archive Updating</h3>
                <p class="text-xs sm:text-sm text-graphite">New curated photographs will appear here shortly.</p>
            </div>
        @else
            <!-- Responsive Multi-Aspect Editorial Masonry Grid -->
            <div id="gallery-grid" class="columns-1 md:columns-2 lg:columns-3 gap-7">
                @foreach ($galleries as $item)
                    @php
                        $categoryTitle = $item->service?->title ?? 'Studio Archive';
                        $serviceFilterId = $item->service_id ? (string) $item->service_id : $categoryTitle;
                        $ratioClass = $item->aspectRatioClass();
                    @endphp
                    <article
                        data-service-id="{{ $serviceFilterId }}"
                        data-category="{{ $categoryTitle }}"
                        data-title="{{ $item->title }}"
                        data-image="{{ $item->imageUrl() }}"
                        data-aspect-ratio="{{ $item->aspect_ratio ?: '4:5' }}"
                        data-camera="{{ $item->camera ?? '' }}"
                        data-lens="{{ $item->lens ?? '' }}"
                        data-lighting="{{ $item->lighting ?? '' }}"
                        onclick="openLightbox(this)"
                        class="gallery-item break-inside-avoid mb-7 group relative rounded-2xl overflow-hidden bg-stone border border-sand cursor-pointer"
                    >
                        <div class="w-full overflow-hidden {{ $ratioClass }}">
                            <img
                                src="{{ $item->imageUrl() }}"
                                alt="{{ $item->title }}"
                                loading="lazy"
                                class="w-full {{ $ratioClass ? 'h-full' : 'h-auto' }} object-cover group-hover:scale-105 transition-transform duration-500 ease-out"
                                onerror="this.src='https://placehold.co/800x600/FAF9F6/9A7B4F?text={{ urlencode($item->title) }}'"
                            />
                        </div>

                        <!-- Floating White Editorial Caption Card -->
                        <div class="absolute bottom-4 left-4 right-4 sm:right-auto sm:min-w-[230px] max-w-[calc(100%-2rem)] bg-white/95 backdrop-blur-sm border border-sand rounded-xl px-4 py-3 shadow-mat translate-y-1 group-hover:translate-y-0 transition-transform duration-300">
                            <span class="block text-[10px] uppercase tracking-[0.2em] text-bronze font-semibold">
                                {{ $categoryTitle }}
                            </span>
                            <h3 class="font-serif text-xl text-ink mt-0.5 leading-tight">
                                {{ $item->title }}
                            </h3>
                        </div>
                    </article>
                @endforeach
            </div>

            <div id="gallery-empty-state" class="hidden rounded-2xl border border-sand bg-alabaster p-12 text-center space-y-2">
                <h3 class="font-serif text-2xl text-ink font-light">No Works in This Category Yet</h3>
                <p class="text-xs sm:text-sm text-graphite">Select another discipline above or view the complete collection.</p>
            </div>
        @endif

    </div>
</section>

<!-- ================= INTERACTIVE FROSTED-ALABASTER LIGHTBOX MODAL ================= -->
<div id="lightbox-modal" class="fixed inset-0 z-50 hidden bg-[#FAF9F6]/95 backdrop-blur-lg flex items-center justify-center p-4 sm:p-8">
    
    <!-- Close Button -->
    <button 
        type="button"
        onclick="closeLightbox()" 
        aria-label="Close Lightbox"
        class="absolute top-6 right-6 z-20 w-11 h-11 rounded-full bg-white border border-sand hover:border-ink text-ink flex items-center justify-center transition-colors shadow-sm">
        <i data-lucide="x" class="w-5 h-5"></i>
    </button>

    <!-- Previous Arrow -->
    <button 
        type="button"
        onclick="navigateLightbox(-1)" 
        aria-label="Previous Photograph"
        class="absolute left-3 sm:left-8 z-20 w-11 h-11 rounded-full bg-white border border-sand hover:border-ink text-ink flex items-center justify-center transition-colors shadow-sm">
        <i data-lucide="chevron-left" class="w-5 h-5"></i>
    </button>

    <!-- Next Arrow -->
    <button 
        type="button"
        onclick="navigateLightbox(1)" 
        aria-label="Next Photograph"
        class="absolute right-3 sm:right-8 z-20 w-11 h-11 rounded-full bg-white border border-sand hover:border-ink text-ink flex items-center justify-center transition-colors shadow-sm">
        <i data-lucide="chevron-right" class="w-5 h-5"></i>
    </button>

    <!-- Matted Lightbox Container -->
    <div data-gsap="lightbox-panel" class="max-w-5xl w-full bg-white rounded-2xl border border-sand shadow-editorial overflow-hidden flex flex-col max-h-[90vh]">
        
        <!-- Crisp White Matted Image Frame -->
        <div class="p-4 sm:p-7 bg-white flex items-center justify-center overflow-hidden">
            <img 
                id="lightbox-img" 
                src="" 
                alt="Gallery Artwork" 
                class="max-h-[58vh] w-auto object-contain rounded-lg"
            />
        </div>

        <!-- Caption & Technical Metadata Strip -->
        <div class="px-6 sm:px-8 py-5 bg-alabaster border-t border-sand flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-3 text-[10px] uppercase tracking-[0.22em] text-bronze font-semibold">
                    <span id="lightbox-category"></span>
                    <span class="text-sandDark">•</span>
                    <span id="lightbox-index" class="text-graphite"></span>
                </div>
                <h3 id="lightbox-title" class="font-serif text-2xl sm:text-3xl text-ink mt-0.5"></h3>
            </div>

            <!-- Technical Metadata Strip -->
            <div id="lightbox-specs" class="flex flex-wrap items-center gap-x-6 gap-y-2 text-xs text-graphite border-t md:border-t-0 pt-3 md:pt-0 border-sand">
                <div id="lightbox-camera-wrap">
                    <span class="block text-[9px] uppercase tracking-[0.2em] text-bronze">Camera</span>
                    <span id="lightbox-camera" class="text-ink font-medium"></span>
                </div>
                <div id="lightbox-lens-wrap" class="border-l border-sand pl-5">
                    <span class="block text-[9px] uppercase tracking-[0.2em] text-bronze">Lens</span>
                    <span id="lightbox-lens" class="text-ink font-medium"></span>
                </div>
                <div id="lightbox-lighting-wrap" class="border-l border-sand pl-5">
                    <span class="block text-[9px] uppercase tracking-[0.2em] text-bronze">Lighting</span>
                    <span id="lightbox-lighting" class="text-ink font-medium"></span>
                </div>
            </div>
        </div>
    </div>
</div>
