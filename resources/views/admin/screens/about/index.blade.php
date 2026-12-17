@extends('admin.layouts.app')

@section('title', 'About Section — LUMEN ATELIER Admin')
@section('page-kicker', 'Studio Narrative')
@section('page-title', 'About Section')

@section('content')
@php
    $metrics = old('metrics', $about->metrics ?? []);
    if (empty($metrics)) {
        $metrics = \App\Models\About::defaultAttributes()['metrics'];
    }
@endphp

<form action="{{ route('admin.about.update', $about) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    @csrf
    @method('PUT')

    <!-- Left Column: Story, Quote & Metrics -->
    <div class="lg:col-span-7 space-y-8">
        <div class="bg-gallery rounded-2xl border border-sand p-7 sm:p-10 shadow-editorial space-y-7">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-5 border-b border-sand">
                <div>
                    <span class="text-[10px] uppercase tracking-[0.22em] text-bronze font-semibold block">Philosophy & Narrative</span>
                    <h2 class="font-serif text-3xl font-light text-ink mt-1">About Us Content</h2>
                </div>
                <a href="{{ route('home') }}#about" target="_blank" rel="noopener" class="inline-flex items-center gap-2 text-[11px] uppercase tracking-[0.18em] text-bronze hover:text-ink font-semibold">
                    <span>Preview Section</span>
                    <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>

            <div>
                <label for="about-eyebrow" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                    Section Eyebrow *
                </label>
                <input
                    type="text"
                    id="about-eyebrow"
                    name="eyebrow"
                    value="{{ old('eyebrow', $about->eyebrow) }}"
                    required
                    maxlength="120"
                    placeholder="01 / About Us"
                    class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2.5 text-sm text-ink transition-colors outline-none"
                />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-7">
                <div>
                    <label for="about-heading" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                        Main Heading *
                    </label>
                    <input
                        type="text"
                        id="about-heading"
                        name="heading"
                        value="{{ old('heading', $about->heading) }}"
                        required
                        maxlength="180"
                        placeholder="Quiet Precision Meets"
                        class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2.5 text-sm text-ink transition-colors outline-none"
                    />
                </div>

                <div>
                    <label for="about-highlight" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                        Italic Bronze Highlight
                    </label>
                    <input
                        type="text"
                        id="about-highlight"
                        name="heading_highlight"
                        value="{{ old('heading_highlight', $about->heading_highlight) }}"
                        maxlength="120"
                        placeholder="Timeless Editorial Craft."
                        class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2.5 text-sm text-ink transition-colors outline-none"
                    />
                </div>
            </div>

            <div>
                <label for="about-description" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                    Studio Philosophy *
                </label>
                <textarea
                    id="about-description"
                    name="description"
                    rows="4"
                    required
                    maxlength="1500"
                    placeholder="At Lumen Atelier, we believe commercial imagery..."
                    class="w-full bg-alabaster rounded-xl border border-sand focus:border-ink p-4 text-sm text-ink transition-colors outline-none resize-none"
                >{{ old('description', $about->description) }}</textarea>
            </div>

            <!-- Pull Quote -->
            <div class="pt-4 border-t border-sand space-y-5">
                <p class="text-[10px] uppercase tracking-[0.22em] text-bronze font-semibold">Editorial Pull-Quote</p>

                <div>
                    <label for="about-quote-text" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                        Quote Text
                    </label>
                    <textarea
                        id="about-quote-text"
                        name="quote_text"
                        rows="2"
                        maxlength="600"
                        placeholder="Light is not merely illumination..."
                        class="w-full bg-alabaster rounded-xl border border-sand focus:border-ink p-4 text-sm text-ink transition-colors outline-none resize-none"
                    >{{ old('quote_text', $about->quote_text) }}</textarea>
                </div>

                <div>
                    <label for="about-quote-author" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                        Quote Attribution
                    </label>
                    <input
                        type="text"
                        id="about-quote-author"
                        name="quote_author"
                        value="{{ old('quote_author', $about->quote_author) }}"
                        maxlength="120"
                        placeholder="— Clara Vance, Creative Director"
                        class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2 text-sm text-ink transition-colors outline-none"
                    />
                </div>
            </div>
        </div>

        <!-- Studio Metrics Strip -->
        <div class="bg-gallery rounded-2xl border border-sand p-7 sm:p-10 shadow-editorial space-y-5">
            <div class="flex items-center justify-between pb-4 border-b border-sand">
                <div>
                    <span class="text-[10px] uppercase tracking-[0.22em] text-bronze font-semibold block">Studio Numbers</span>
                    <h3 class="font-serif text-2xl font-light text-ink mt-0.5">Metrics Strip</h3>
                </div>
                <button
                    type="button"
                    id="add-about-metric-btn"
                    class="inline-flex items-center gap-1.5 text-[11px] uppercase tracking-[0.16em] text-bronze hover:text-ink font-semibold"
                >
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Add Metric</span>
                </button>
            </div>

            <div id="about-metrics-repeater" class="space-y-4">
                @foreach ($metrics as $index => $metric)
                    <div class="about-metric-row grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                        <div class="sm:col-span-3">
                            <label class="block text-[10px] uppercase tracking-[0.18em] text-graphite mb-1">Value</label>
                            <input
                                type="text"
                                name="metrics[{{ $index }}][value]"
                                value="{{ $metric['value'] ?? '' }}"
                                maxlength="20"
                                placeholder="340"
                                class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2 text-sm text-ink outline-none"
                            />
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-[10px] uppercase tracking-[0.18em] text-graphite mb-1">Suffix</label>
                            <input
                                type="text"
                                name="metrics[{{ $index }}][suffix]"
                                value="{{ $metric['suffix'] ?? '' }}"
                                maxlength="10"
                                placeholder="+"
                                class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2 text-sm text-ink outline-none"
                            />
                        </div>
                        <div class="sm:col-span-6">
                            <label class="block text-[10px] uppercase tracking-[0.18em] text-graphite mb-1">Label</label>
                            <input
                                type="text"
                                name="metrics[{{ $index }}][label]"
                                value="{{ $metric['label'] ?? '' }}"
                                maxlength="60"
                                placeholder="Campaigns"
                                class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2 text-sm text-ink outline-none"
                            />
                        </div>
                        <div class="sm:col-span-1 flex justify-end">
                            <button
                                type="button"
                                class="remove-metric-btn p-2 rounded-full bg-stone border border-sand hover:border-ink text-graphite hover:text-ink transition-colors"
                                aria-label="Remove metric"
                            >
                                <i data-lucide="x" class="w-3.5 h-3.5"></i>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Right Column: Matted Studio BTS Photo -->
    <div class="lg:col-span-5">
        <div class="bg-gallery rounded-2xl border border-sand p-7 sm:p-8 shadow-editorial space-y-6">
            <div class="pb-4 border-b border-sand">
                <span class="text-[10px] uppercase tracking-[0.22em] text-bronze font-semibold block">Matted Frame</span>
                <h3 class="font-serif text-2xl font-light text-ink mt-0.5">Studio Photograph</h3>
            </div>

            <div class="p-3 rounded-2xl bg-alabaster border border-sand">
                <div class="overflow-hidden rounded-xl aspect-[4/5] bg-stone">
                    <img
                        id="about-image-preview"
                        src="{{ $about->imageUrl() }}"
                        alt="{{ $about->image_alt ?? 'About Studio Photograph' }}"
                        class="w-full h-full object-cover"
                    />
                </div>
            </div>

            <div class="upload-image space-y-2.5">
                <label for="about-image-input" class="block text-[11px] uppercase tracking-[0.18em] text-graphite">
                    Upload Replacement Image (Auto-converted to WebP)
                </label>
                <input
                    type="file"
                    id="about-image-input"
                    data-name="image"
                    data-size="1200"
                    data-image-preview="about-image-preview"
                    accept="image/*"
                    class="block w-full text-xs text-graphite file:mr-4 file:py-2 file:px-4 file:rounded-full file:border file:border-sand file:text-[11px] file:uppercase file:tracking-[0.16em] file:bg-stone file:text-ink hover:file:border-ink"
                />
                <p data-webp-status="image" class="hidden text-[11px] text-bronze font-medium"></p>
                @if ($about->hasCustomImage())
                    <label class="inline-flex items-center gap-2 text-xs text-graphite cursor-pointer pt-1">
                        <input type="checkbox" name="reset_image" value="1" class="accent-ink rounded border-sandDark" />
                        <span>Reset to default photograph</span>
                    </label>
                @endif
            </div>

            <div>
                <label for="about-image-alt" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                    Image Alt Text
                </label>
                <input
                    type="text"
                    id="about-image-alt"
                    name="image_alt"
                    value="{{ old('image_alt', $about->image_alt) }}"
                    maxlength="180"
                    class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2 text-sm text-ink outline-none"
                />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="about-image-caption" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                        Frame Caption
                    </label>
                    <input
                        type="text"
                        id="about-image-caption"
                        name="image_caption"
                        value="{{ old('image_caption', $about->image_caption) }}"
                        maxlength="120"
                        placeholder="North Daylight Loft — Stage A"
                        class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2 text-sm text-ink outline-none"
                    />
                </div>

                <div>
                    <label for="about-established" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                        Established Text
                    </label>
                    <input
                        type="text"
                        id="about-established"
                        name="established_text"
                        value="{{ old('established_text', $about->established_text) }}"
                        maxlength="60"
                        placeholder="Est. 2018"
                        class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2 text-sm text-ink outline-none"
                    />
                </div>
            </div>

            <button
                type="submit"
                class="w-full inline-flex items-center justify-center gap-3 px-8 py-4 rounded-full bg-ink hover:bg-bronze text-white text-xs uppercase tracking-[0.2em] font-medium transition-colors"
            >
                <span>Save About Section</span>
                <i data-lucide="check" class="w-4 h-4"></i>
            </button>
        </div>
    </div>
</form>
@endsection
