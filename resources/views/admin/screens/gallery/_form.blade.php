@php
    $selectedServiceId = old('service_id', $gallery->service_id);
    $selectedRatio = old('aspect_ratio', $gallery->aspect_ratio ?: '4:5');
    $selectedRatioCss = $aspectRatios[$selectedRatio]['css'] ?? 'aspect-[4/5]';
@endphp

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    <!-- Left Column: Category, Title, Aspect Ratio & Lightbox Metadata -->
    <div class="lg:col-span-7 space-y-8">
        <div class="bg-gallery rounded-2xl border border-sand p-7 sm:p-10 shadow-editorial space-y-7">
            <div class="flex items-center justify-between pb-5 border-b border-sand">
                <div>
                    <span class="text-[10px] uppercase tracking-[0.22em] text-bronze font-semibold block">Gallery Archive Entry</span>
                    <h2 class="font-serif text-3xl font-light text-ink mt-1">{{ $heading }}</h2>
                </div>
                <a href="{{ route('admin.gallery.index') }}" class="text-[11px] uppercase tracking-[0.18em] text-graphite hover:text-ink">
                    ← Back to Gallery
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-7">
                <div>
                    <label for="gallery-service-id" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                        Category (Service) *
                    </label>
                    <select
                        id="gallery-service-id"
                        name="service_id"
                        required
                        class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2.5 text-sm text-ink transition-colors outline-none"
                    >
                        <option value="">Select a service category...</option>
                        @foreach ($services as $service)
                            <option value="{{ $service->id }}" @selected((string) $selectedServiceId === (string) $service->id)>
                                {{ $service->title }}{{ $service->is_active ? '' : ' (Hidden)' }}
                            </option>
                        @endforeach
                    </select>
                    @if ($services->isEmpty())
                        <p class="mt-2 text-xs text-bronze">
                            No services exist yet. <a href="{{ route('admin.service.create') }}" class="underline font-medium">Create a service first →</a>
                        </p>
                    @endif
                </div>

                <div>
                    <label for="gallery-title" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                        Artwork Title *
                    </label>
                    <input
                        type="text"
                        id="gallery-title"
                        name="title"
                        value="{{ old('title', $gallery->title) }}"
                        required
                        maxlength="140"
                        placeholder="Botanical Serum Study"
                        class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2.5 text-sm text-ink transition-colors outline-none"
                    />
                </div>
            </div>

            <!-- Interactive Aspect Ratio Selector -->
            <div class="space-y-3 pt-2">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <label class="block text-[11px] uppercase tracking-[0.18em] text-bronze font-semibold">
                        Frame Aspect Ratio *
                    </label>
                    <span class="text-[11px] text-graphite">
                        Uploaded photos auto-crop & convert to WebP in this ratio
                    </span>
                </div>

                <div id="gallery-aspect-options" class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                    @foreach ($aspectRatios as $ratioKey => $ratioMeta)
                        @php
                            $isChecked = $selectedRatio === $ratioKey;
                        @endphp
                        <label
                            data-aspect-option="{{ $ratioKey }}"
                            data-aspect-css="{{ $ratioMeta['css'] }}"
                            class="gallery-aspect-card cursor-pointer rounded-xl border p-3 transition-all {{ $isChecked ? 'bg-ink text-white border-ink shadow-sm' : 'bg-alabaster text-ink border-sand hover:border-bronze' }}"
                        >
                            <input
                                type="radio"
                                name="aspect_ratio"
                                value="{{ $ratioKey }}"
                                data-aspect-css="{{ $ratioMeta['css'] }}"
                                @checked($isChecked)
                                class="sr-only gallery-aspect-radio"
                            />
                            <span class="block text-xs font-semibold tracking-wide">{{ $ratioMeta['label'] }}</span>
                            <span class="block text-[10px] mt-0.5 {{ $isChecked ? 'text-white/75' : 'text-graphite' }} gallery-aspect-desc">
                                {{ $ratioMeta['description'] }}
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Crop Focal Alignment (Used when selecting or re-cropping an image) -->
            <div class="pt-2 flex flex-wrap items-center justify-between gap-4 border-t border-sand">
                <div>
                    <span class="block text-[11px] uppercase tracking-[0.18em] text-graphite">Crop Alignment</span>
                    <span class="text-[11px] text-graphite/80">Choose framing anchor when cropping into the target ratio</span>
                </div>
                <select
                    id="gallery-crop-focus"
                    aria-label="Crop focus alignment"
                    class="bg-alabaster border border-sand focus:border-ink rounded-full px-4 py-2 text-xs text-ink outline-none"
                >
                    <option value="center" selected>Center Frame</option>
                    <option value="top">Top / Portrait Headroom</option>
                    <option value="bottom">Bottom Edge</option>
                    <option value="left">Left Edge</option>
                    <option value="right">Right Edge</option>
                </select>
            </div>
        </div>

        <!-- Lightbox Technical Notes -->
        <div class="bg-gallery rounded-2xl border border-sand p-7 sm:p-10 shadow-editorial space-y-6">
            <div class="pb-4 border-b border-sand">
                <span class="text-[10px] uppercase tracking-[0.22em] text-bronze font-semibold block">Lightbox Monograph Strip</span>
                <h3 class="font-serif text-2xl font-light text-ink mt-0.5">Technical Notes (Optional)</h3>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div>
                    <label for="gallery-camera" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                        Camera System
                    </label>
                    <input
                        type="text"
                        id="gallery-camera"
                        name="camera"
                        value="{{ old('camera', $gallery->camera) }}"
                        maxlength="120"
                        placeholder="Phase One XF IQ4 150MP"
                        class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2.5 text-sm text-ink transition-colors outline-none"
                    />
                </div>

                <div>
                    <label for="gallery-lens" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                        Lens
                    </label>
                    <input
                        type="text"
                        id="gallery-lens"
                        name="lens"
                        value="{{ old('lens', $gallery->lens) }}"
                        maxlength="120"
                        placeholder="Schneider 120mm Macro"
                        class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2.5 text-sm text-ink transition-colors outline-none"
                    />
                </div>

                <div>
                    <label for="gallery-lighting" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                        Lighting Setup
                    </label>
                    <input
                        type="text"
                        id="gallery-lighting"
                        name="lighting"
                        value="{{ old('lighting', $gallery->lighting) }}"
                        maxlength="120"
                        placeholder="Natural Daylight + Bounce"
                        class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2.5 text-sm text-ink transition-colors outline-none"
                    />
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Live Aspect-Ratio Upload Frame & Publishing -->
    <div class="lg:col-span-5 space-y-8">
        <div class="bg-gallery rounded-2xl border border-sand p-7 sm:p-8 shadow-editorial space-y-6">
            <div class="flex items-center justify-between pb-4 border-b border-sand">
                <div>
                    <span class="text-[10px] uppercase tracking-[0.22em] text-bronze font-semibold block">Matted Frame Preview</span>
                    <h3 class="font-serif text-2xl font-light text-ink mt-0.5">Artwork Photograph</h3>
                </div>
                <span id="gallery-preview-ratio-badge" class="px-3 py-1 rounded-full bg-alabaster border border-sand text-[10px] uppercase tracking-[0.18em] text-bronze font-semibold">
                    {{ $aspectRatios[$selectedRatio]['label'] ?? $selectedRatio }}
                </span>
            </div>

            <div class="p-4 rounded-2xl bg-alabaster border border-sand flex items-center justify-center">
                <div
                    id="gallery-preview-frame"
                    class="w-full max-w-sm overflow-hidden rounded-xl bg-stone border border-sand/60 {{ $selectedRatioCss }}"
                >
                    <img
                        id="gallery-image-preview"
                        src="{{ old('image') && str_starts_with(old('image'), 'data:image/') ? old('image') : ($gallery->exists ? $gallery->imageUrl() : 'https://placehold.co/900x1125/F4F2EE/9A7B4F?text=Select+Photograph') }}"
                        alt="{{ $gallery->title ?: 'Gallery Preview' }}"
                        class="w-full h-full object-cover"
                    />
                </div>
            </div>

            <div class="upload-image space-y-2.5">
                <label for="gallery-image-input" class="block text-[11px] uppercase tracking-[0.18em] text-graphite">
                    {{ $gallery->exists ? 'Replace Image (Auto-cropped to selected ratio & WebP)' : 'Upload Image (Auto-cropped to selected ratio & WebP) *' }}
                </label>
                <input
                    type="file"
                    id="gallery-image-input"
                    data-gallery-crop="image"
                    data-gallery-preview="gallery-image-preview"
                    data-size="1600"
                    accept="image/*"
                    @if (!$gallery->exists) data-gallery-required="1" @endif
                    class="block w-full text-xs text-graphite file:mr-4 file:py-2 file:px-4 file:rounded-full file:border file:border-sand file:text-[11px] file:uppercase file:tracking-[0.16em] file:bg-stone file:text-ink hover:file:border-ink"
                />
                <p id="gallery-webp-status" class="hidden text-[11px] text-bronze font-medium"></p>
                @if (old('image') && str_starts_with(old('image'), 'data:image/'))
                    <textarea name="image" class="hidden">{{ old('image') }}</textarea>
                @endif
            </div>

            <div class="grid grid-cols-2 gap-5 pt-2 border-t border-sand">
                <div>
                    <label for="gallery-sort-order" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                        Display Order
                    </label>
                    <input
                        type="number"
                        id="gallery-sort-order"
                        name="sort_order"
                        min="0"
                        max="9999"
                        value="{{ old('sort_order', $gallery->sort_order ?? 0) }}"
                        class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2 text-sm text-ink outline-none"
                    />
                </div>

                <div class="flex items-end pb-2">
                    <label class="inline-flex items-center gap-2.5 text-xs text-ink cursor-pointer">
                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            @checked(old('is_active', $gallery->is_active ?? true))
                            class="w-4 h-4 accent-ink rounded border-sandDark"
                        />
                        <span>Active in Gallery</span>
                    </label>
                </div>
            </div>

            <button
                type="submit"
                class="w-full inline-flex items-center justify-center gap-3 px-8 py-4 rounded-full bg-ink hover:bg-bronze text-white text-xs uppercase tracking-[0.2em] font-medium transition-colors"
            >
                <span>{{ $submitLabel }}</span>
                <i data-lucide="check" class="w-4 h-4"></i>
            </button>
        </div>
    </div>
</div>
