@php
    $features = old('features', $service->features ?? []);
    if (empty($features)) {
        $features = [''];
    }
@endphp

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    <!-- Left Column: Service Copy, Details & Features -->
    <div class="lg:col-span-7 space-y-8">
        <div class="bg-gallery rounded-2xl border border-sand p-7 sm:p-10 shadow-editorial space-y-7">
            <div class="flex items-center justify-between pb-5 border-b border-sand">
                <div>
                    <span class="text-[10px] uppercase tracking-[0.22em] text-bronze font-semibold block">Service & Gallery Category</span>
                    <h2 class="font-serif text-3xl font-light text-ink mt-1">{{ $heading }}</h2>
                </div>
                <a href="{{ route('admin.service.index') }}" class="text-[11px] uppercase tracking-[0.18em] text-graphite hover:text-ink">
                    ← Back to List
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-7">
                <div>
                    <label for="service-title" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                        Service Title *
                    </label>
                    <input
                        type="text"
                        id="service-title"
                        name="title"
                        value="{{ old('title', $service->title) }}"
                        required
                        maxlength="120"
                        placeholder="Product Shoot"
                        class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2.5 text-sm text-ink transition-colors outline-none"
                    />
                </div>

                <div>
                    <label for="service-subtitle" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                        Discipline Tag / Subtitle
                    </label>
                    <input
                        type="text"
                        id="service-subtitle"
                        name="subtitle"
                        value="{{ old('subtitle', $service->subtitle) }}"
                        maxlength="100"
                        placeholder="Stills & Still Life"
                        class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2.5 text-sm text-ink transition-colors outline-none"
                    />
                </div>
            </div>

            <div>
                <label for="service-short-description" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                    Card Short Summary *
                </label>
                <textarea
                    id="service-short-description"
                    name="short_description"
                    rows="2"
                    required
                    maxlength="500"
                    placeholder="Concise summary shown on the service card..."
                    class="w-full bg-alabaster rounded-xl border border-sand focus:border-ink p-4 text-sm text-ink transition-colors outline-none resize-none"
                >{{ old('short_description', $service->short_description) }}</textarea>
            </div>

            <div>
                <label for="service-details" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                    Full Service Details (Shown in Popup Modal) *
                </label>
                <textarea
                    id="service-details"
                    name="details"
                    rows="6"
                    required
                    maxlength="4000"
                    placeholder="Share full production workflow, deliverables, studio setup, turnaround, and usage details shown when visitors open the service details modal..."
                    class="w-full bg-alabaster rounded-xl border border-sand focus:border-ink p-4 text-sm text-ink transition-colors outline-none resize-y"
                >{{ old('details', $service->details) }}</textarea>
            </div>
        </div>

        <!-- Included Highlights / Features -->
        <div class="bg-gallery rounded-2xl border border-sand p-7 sm:p-10 shadow-editorial space-y-5">
            <div class="flex items-center justify-between pb-4 border-b border-sand">
                <div>
                    <span class="text-[10px] uppercase tracking-[0.22em] text-bronze font-semibold block">Deliverable Bullets</span>
                    <h3 class="font-serif text-2xl font-light text-ink mt-0.5">Included Highlights</h3>
                </div>
                <button
                    type="button"
                    id="add-service-feature-btn"
                    class="inline-flex items-center gap-1.5 text-[11px] uppercase tracking-[0.16em] text-bronze hover:text-ink font-semibold"
                >
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Add Bullet</span>
                </button>
            </div>

            <div id="service-features-repeater" class="space-y-3">
                @foreach ($features as $feature)
                    <div class="service-feature-row flex items-center gap-3">
                        <input
                            type="text"
                            name="features[]"
                            value="{{ $feature }}"
                            maxlength="160"
                            placeholder="Art-directed prop & architectural set styling"
                            class="flex-1 bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2 text-sm text-ink outline-none"
                        />
                        <button
                            type="button"
                            class="remove-feature-btn p-2 rounded-full bg-stone border border-sand hover:border-ink text-graphite hover:text-ink transition-colors"
                            aria-label="Remove feature"
                        >
                            <i data-lucide="x" class="w-3.5 h-3.5"></i>
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Right Column: Image Upload (WebP) & Publishing -->
    <div class="lg:col-span-5 space-y-8">
        <div class="bg-gallery rounded-2xl border border-sand p-7 sm:p-8 shadow-editorial space-y-6">
            <div class="pb-4 border-b border-sand">
                <span class="text-[10px] uppercase tracking-[0.22em] text-bronze font-semibold block">Preview Media</span>
                <h3 class="font-serif text-2xl font-light text-ink mt-0.5">Service Cover Photo</h3>
            </div>

            <div class="p-3 rounded-2xl bg-alabaster border border-sand">
                <div class="overflow-hidden rounded-xl aspect-[16/10] bg-stone">
                    <img
                        id="service-image-preview"
                        src="{{ $service->imageUrl() }}"
                        alt="{{ $service->title ?: 'Service Preview' }}"
                        class="w-full h-full object-cover"
                    />
                </div>
            </div>

            <div class="upload-image space-y-2.5">
                <label for="service-image-input" class="block text-[11px] uppercase tracking-[0.18em] text-graphite">
                    Upload Image (Auto-converted to WebP)
                </label>
                <input
                    type="file"
                    id="service-image-input"
                    data-name="image"
                    data-size="1080"
                    data-image-preview="service-image-preview"
                    accept="image/*"
                    class="block w-full text-xs text-graphite file:mr-4 file:py-2 file:px-4 file:rounded-full file:border file:border-sand file:text-[11px] file:uppercase file:tracking-[0.16em] file:bg-stone file:text-ink hover:file:border-ink"
                />
                <p data-webp-status="image" class="hidden text-[11px] text-bronze font-medium"></p>

                @if ($service->exists && $service->getRawOriginal('image') && $service->getRawOriginal('image') !== \App\Models\Service::DEFAULT_IMAGE)
                    <label class="inline-flex items-center gap-2 text-xs text-graphite cursor-pointer pt-1">
                        <input type="checkbox" name="reset_image" value="1" class="accent-ink rounded border-sandDark" />
                        <span>Reset to default photograph</span>
                    </label>
                @endif
            </div>

            <div class="grid grid-cols-2 gap-5 pt-2 border-t border-sand">
                <div>
                    <label for="service-sort-order" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                        Display Order
                    </label>
                    <input
                        type="number"
                        id="service-sort-order"
                        name="sort_order"
                        min="0"
                        max="9999"
                        value="{{ old('sort_order', $service->sort_order ?? 0) }}"
                        class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2 text-sm text-ink outline-none"
                    />
                </div>

                <div class="flex items-end pb-2">
                    <label class="inline-flex items-center gap-2.5 text-xs text-ink cursor-pointer">
                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            @checked(old('is_active', $service->is_active ?? true))
                            class="w-4 h-4 accent-ink rounded border-sandDark"
                        />
                        <span>Active on website</span>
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
