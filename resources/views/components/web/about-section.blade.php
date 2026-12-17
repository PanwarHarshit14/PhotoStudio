<!-- ================= 3. ABOUT US (WARM ALABASTER #FAF9F6) ================= -->
@php
    $defaults = \App\Models\About::defaultAttributes();
    $eyebrow = $about?->eyebrow ?: $defaults['eyebrow'];
    $heading = $about?->heading ?: $defaults['heading'];
    $headingHighlight = $about !== null ? $about->heading_highlight : $defaults['heading_highlight'];
    $description = $about?->description ?: $defaults['description'];
    $quoteText = $about !== null ? $about->quote_text : $defaults['quote_text'];
    $quoteAuthor = $about !== null ? $about->quote_author : $defaults['quote_author'];
    $metrics = !empty($about?->metrics) ? $about->metrics : $defaults['metrics'];
    $image = $about ? $about->imageUrl() : $defaults['image'];
    $imageAlt = $about?->image_alt ?: $defaults['image_alt'];
    $imageCaption = $about !== null ? $about->image_caption : $defaults['image_caption'];
    $establishedText = $about !== null ? $about->established_text : $defaults['established_text'];
@endphp

<section id="about" class="bg-alabaster py-24 sm:py-32 border-t border-sand">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-14 lg:gap-16 items-center">
            
            <!-- Left (5 Cols): Gallery-Matted Studio BTS Photo with Offset Bronze Border -->
            <div class="lg:col-span-5 relative">
                <!-- Offset Hairline Bronze Decorative Border -->
                <div data-gsap="about-offset-border" class="absolute -top-4 -left-4 w-[90%] h-[92%] rounded-2xl border border-bronze/50 pointer-events-none"></div>
                
                <!-- Crisp White Matted Frame -->
                <div data-gsap="about-frame" class="relative z-10 bg-white p-3.5 sm:p-4 rounded-2xl border border-sand shadow-editorial">
                    <div class="overflow-hidden rounded-xl aspect-[4/5] bg-stone">
                        <img 
                            src="{{ $image }}" 
                            alt="{{ $imageAlt }}" 
                            class="w-full h-full object-cover hover:scale-105 transition-transform duration-700"
                            onerror="this.src='https://placehold.co/800x1000/F4F2EE/9A7B4F?text=Studio+Craft'"
                        />
                    </div>
                    @if (!empty($imageCaption) || !empty($establishedText))
                        <div class="pt-3.5 px-1 flex items-center justify-between text-[11px] text-graphite">
                            <span class="uppercase tracking-[0.2em]">{{ $imageCaption }}</span>
                            <span class="font-serif italic text-bronze">{{ $establishedText }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right (7 Cols): Philosophy Narrative, Pull-Quote & Studio Metrics -->
            <div data-gsap="about-content" class="lg:col-span-7 space-y-8 lg:pl-6">
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-[1px] bg-bronze"></span>
                        <span class="text-[11px] uppercase tracking-[0.25em] text-bronze font-semibold">{{ $eyebrow }}</span>
                    </div>
                    <h2 class="font-serif text-4xl sm:text-5xl font-light text-ink leading-[1.12]">
                        {{ $heading }}
                        @if (!empty($headingHighlight))
                            <span class="italic font-normal text-bronze">{{ $headingHighlight }}</span>
                        @endif
                    </h2>
                </div>

                <p class="text-graphite text-base sm:text-lg font-light leading-relaxed">
                    {{ $description }}
                </p>

                <!-- Refined Italicized Pull-Quote -->
                @if (!empty($quoteText))
                    <blockquote class="pl-6 border-l-2 border-bronze py-1">
                        <p class="font-serif italic text-2xl sm:text-3xl text-ink/90 leading-snug font-light">
                            “{{ trim($quoteText, " \t\n\r\0\x0B“”\"") }}”
                        </p>
                        @if (!empty($quoteAuthor))
                            <footer class="mt-2 text-xs uppercase tracking-[0.2em] text-graphite">
                                {{ $quoteAuthor }}
                            </footer>
                        @endif
                    </blockquote>
                @endif

                <!-- Studio Metrics Strip -->
                @if (!empty($metrics))
                    @php
                        $metricCount = count($metrics);
                        $metricGridClass = match (true) {
                            $metricCount >= 4 => 'grid-cols-2 sm:grid-cols-4',
                            $metricCount === 2 => 'grid-cols-2',
                            $metricCount === 1 => 'grid-cols-1',
                            default => 'grid-cols-3',
                        };
                    @endphp
                    <div class="pt-8 border-t border-sand grid {{ $metricGridClass }} gap-4 sm:gap-8">
                        @foreach ($metrics as $index => $metric)
                            <div class="{{ $index > 0 ? 'sm:border-l sm:border-sand sm:pl-8' : '' }} {{ $metricCount <= 3 && $index > 0 ? 'border-l border-sand pl-4' : '' }}">
                                <p class="font-serif text-3xl sm:text-5xl text-ink font-normal">
                                    {{ $metric['value'] ?? '' }}@if (!empty($metric['suffix']))<span class="text-bronze">{{ $metric['suffix'] }}</span>@endif
                                </p>
                                <p class="text-[11px] uppercase tracking-[0.18em] text-graphite mt-1.5">{{ $metric['label'] ?? '' }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>
</section>
