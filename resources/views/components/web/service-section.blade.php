<!-- ================= 5. SERVICES (WARM ALABASTER #FAF9F6) ================= -->
<section id="services" class="bg-alabaster py-24 sm:py-32 border-t border-sand">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">
        
        <!-- Section Header -->
        <div data-gsap="services-header" class="text-center max-w-2xl mx-auto mb-16 space-y-4">
            <div class="inline-flex items-center gap-3">
                <span class="w-8 h-[1px] bg-bronze"></span>
                <span class="text-[11px] uppercase tracking-[0.25em] text-bronze font-semibold">03 / Studio Capabilities</span>
                <span class="w-8 h-[1px] bg-bronze"></span>
            </div>
            <h2 class="font-serif text-4xl sm:text-5xl font-light text-ink">
                Architectural <span class="italic font-normal text-bronze">Services</span>
            </h2>
            <p class="text-graphite text-sm sm:text-base font-light leading-relaxed">
                Bespoke visual production crafted for e-commerce brands, corporate leaders, and commercial film campaigns.
            </p>
        </div>

        <!-- Architectural Service Cards Slider (Swiper) -->
        <div class="relative">
            <div class="swiper services-swiper py-2">
                <div class="swiper-wrapper">
                    @foreach ($services as $index => $service)
                        @php
                            $cardNumber = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
                            $features = is_array($service->features) ? array_values(array_filter($service->features)) : [];
                        @endphp
                        <div class="swiper-slide !h-auto flex">
                            <article class="w-full group bg-white rounded-2xl border border-sand overflow-hidden flex flex-col justify-between transition-all duration-500 hover:-translate-y-1.5 hover:shadow-editorial hover:border-bronze/50">
                                <div>
                                    <!-- Top Edge Editorial Preview Photo -->
                                    <div class="h-60 overflow-hidden bg-stone border-b border-sand">
                                        <img 
                                            src="{{ $service->imageUrl() }}" 
                                            alt="{{ $service->title }}" 
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out"
                                            onerror="this.src='https://placehold.co/800x500/F4F2EE/9A7B4F?text={{ urlencode($service->title) }}'"
                                        />
                                    </div>

                                    <div class="p-8 space-y-5">
                                        <div class="flex items-baseline justify-between">
                                            <span class="font-serif italic text-3xl text-bronze">{{ $cardNumber }}</span>
                                            @if ($service->subtitle)
                                                <span class="text-[10px] uppercase tracking-[0.2em] text-graphite">{{ $service->subtitle }}</span>
                                            @endif
                                        </div>

                                        <div>
                                            <h3 class="font-serif text-3xl text-ink font-normal">{{ $service->title }}</h3>
                                            <p class="text-sm text-graphite font-light leading-relaxed mt-2">
                                                {{ $service->short_description }}
                                            </p>
                                        </div>

                                        @if (!empty($features))
                                            <ul class="space-y-2.5 pt-2 text-xs sm:text-sm text-ink/90 font-light">
                                                @foreach ($features as $feature)
                                                    <li class="flex items-start gap-2.5">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-bronze mt-2 shrink-0"></span>
                                                        <span>{{ $feature }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </div>
                                </div>

                                <div class="px-8 py-6 border-t border-sand bg-alabaster/50 flex items-center justify-between gap-4">
                                    <button
                                        type="button"
                                        onclick="openServiceModal(this)"
                                        data-service-id="{{ $service->id ?? '' }}"
                                        data-service-number="{{ $cardNumber }}"
                                        data-service-title="{{ $service->title }}"
                                        data-service-subtitle="{{ $service->subtitle ?? '' }}"
                                        data-service-image="{{ $service->imageUrl() }}"
                                        data-service-details="{{ $service->details }}"
                                        data-service-features='@json($features)'
                                        class="inline-flex items-center gap-1.5 text-xs uppercase tracking-[0.18em] font-medium text-graphite hover:text-ink transition-colors"
                                    >
                                        <i data-lucide="info" class="w-3.5 h-3.5 text-bronze"></i>
                                        <span>View Details</span>
                                    </button>

                                    <button 
                                        type="button"
                                        onclick="selectServiceAndScroll(@js($service->title), {{ $service->id ?? 'null' }})" 
                                        class="inline-flex items-center gap-2 text-xs uppercase tracking-[0.2em] font-semibold text-ink hover:text-bronze transition-colors">
                                        <span>Inquire Now</span>
                                        <span>→</span>
                                    </button>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Slider Controls -->
            <div class="mt-10 flex items-center justify-between gap-4">
                <div class="services-swiper-pagination flex items-center gap-2"></div>

                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        aria-label="Previous Services"
                        class="services-swiper-prev w-11 h-11 rounded-full bg-white border border-sand hover:border-ink disabled:opacity-40 text-ink flex items-center justify-center transition-colors shadow-sm"
                    >
                        <i data-lucide="chevron-left" class="w-5 h-5"></i>
                    </button>
                    <button
                        type="button"
                        aria-label="Next Services"
                        class="services-swiper-next w-11 h-11 rounded-full bg-white border border-sand hover:border-ink disabled:opacity-40 text-ink flex items-center justify-center transition-colors shadow-sm"
                    >
                        <i data-lucide="chevron-right" class="w-5 h-5"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= SERVICE DETAILS POPUP MODAL ================= -->
<div id="service-detail-modal" class="fixed inset-0 z-50 hidden bg-[#FAF9F6]/95 backdrop-blur-lg flex items-center justify-center p-4 sm:p-8" role="dialog" aria-modal="true" aria-labelledby="service-modal-title">
    <div data-gsap="service-modal-panel" class="relative max-w-3xl w-full bg-white rounded-2xl border border-sand shadow-editorial overflow-hidden flex flex-col max-h-[90vh]">
        <button
            type="button"
            onclick="closeServiceModal()"
            aria-label="Close Service Details"
            class="absolute top-4 right-4 z-20 w-10 h-10 rounded-full bg-white/95 border border-sand hover:border-ink text-ink flex items-center justify-center transition-colors shadow-sm"
        >
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>

        <div class="h-56 sm:h-64 bg-stone border-b border-sand overflow-hidden shrink-0">
            <img
                id="service-modal-image"
                src=""
                alt="Service Preview"
                class="w-full h-full object-cover"
            />
        </div>

        <div class="p-6 sm:p-8 overflow-y-auto space-y-6">
            <div class="space-y-2 border-b border-sand pb-5">
                <div class="flex items-center gap-3 text-[10px] uppercase tracking-[0.22em] text-bronze font-semibold">
                    <span id="service-modal-number"></span>
                    <span id="service-modal-dot" class="text-sandDark">•</span>
                    <span id="service-modal-subtitle" class="text-graphite"></span>
                </div>
                <h3 id="service-modal-title" class="font-serif text-3xl sm:text-4xl text-ink font-light"></h3>
            </div>

            <div class="space-y-4">
                <p id="service-modal-details" class="text-sm sm:text-base text-graphite font-light leading-relaxed whitespace-pre-line"></p>
            </div>

            <div id="service-modal-features-wrap" class="pt-4 border-t border-sand space-y-3">
                <p class="text-[10px] uppercase tracking-[0.22em] text-bronze font-semibold">What's Included</p>
                <ul id="service-modal-features" class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs sm:text-sm text-ink/90 font-light"></ul>
            </div>
        </div>

        <div class="px-6 sm:px-8 py-5 bg-alabaster border-t border-sand flex flex-col sm:flex-row sm:items-center justify-between gap-4 shrink-0">
            <span class="text-xs text-graphite">Tailored production treatments prepared within 24 hours.</span>
            <button
                type="button"
                onclick="inquireFromServiceModal()"
                class="inline-flex items-center justify-center gap-2.5 px-7 py-3 rounded-full bg-ink hover:bg-bronze text-white text-xs uppercase tracking-[0.2em] font-medium transition-colors"
            >
                <span>Inquire About This Service</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </button>
        </div>
    </div>
</div>
