@extends('admin.layouts.app')

@section('title', 'Contact & Studio Settings — LUMEN ATELIER Admin')
@section('page-kicker', 'Studio Configuration')
@section('page-title', 'Contact & Settings')

@section('content')
@php
    $phones = old('phones', $contact->phones ?? []);
    if (empty($phones)) {
        $phones = [''];
    }
    $social = old('social_links', $contact->social_links ?? []);
@endphp

<form action="{{ route('admin.contact.update', $contact) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    @csrf
    @method('PUT')

    <!-- Left Column: Studio Contact Details -->
    <div class="lg:col-span-7 bg-gallery rounded-2xl border border-sand p-7 sm:p-10 shadow-editorial space-y-7">
        <div class="pb-5 border-b border-sand">
            <span class="text-[10px] uppercase tracking-[0.22em] text-bronze font-semibold block">Public Contact Section</span>
            <h2 class="font-serif text-3xl font-light text-ink mt-1">Studio Identity & Contact</h2>
            <p class="text-xs text-graphite mt-1">
                These details are shared across the public contact section, email templates, and page metadata.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-7">
            <div>
                <label for="studio-name" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                    Studio Name *
                </label>
                <input
                    type="text"
                    id="studio-name"
                    name="name"
                    value="{{ old('name', $contact->name) }}"
                    required
                    maxlength="150"
                    placeholder="Lumen Atelier"
                    class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2.5 text-sm text-ink transition-colors outline-none"
                />
            </div>

            <div>
                <label for="studio-email" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                    Studio Email
                </label>
                <input
                    type="email"
                    id="studio-email"
                    name="email"
                    value="{{ old('email', $contact->email) }}"
                    maxlength="255"
                    placeholder="bookings@lumenatelier.studio"
                    class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2.5 text-sm text-ink transition-colors outline-none"
                />
            </div>
        </div>

        <!-- Dynamic Phone Numbers -->
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <label class="block text-[11px] uppercase tracking-[0.18em] text-graphite">
                    Direct Phone Numbers
                </label>
                <button
                    type="button"
                    id="add-phone-btn"
                    class="inline-flex items-center gap-1.5 text-[11px] uppercase tracking-[0.16em] text-bronze hover:text-ink font-semibold"
                >
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Add Phone</span>
                </button>
            </div>

            <div id="phones-repeater" class="space-y-3">
                @foreach ($phones as $phone)
                    <div class="phone-row flex items-center gap-3">
                        <input
                            type="text"
                            name="phones[]"
                            value="{{ $phone }}"
                            maxlength="30"
                            placeholder="+1 (212) 555-0194"
                            class="flex-1 bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2 text-sm text-ink transition-colors outline-none"
                        />
                        <button
                            type="button"
                            class="remove-phone-btn p-2 rounded-full bg-stone border border-sand hover:border-ink text-graphite hover:text-ink transition-colors"
                            aria-label="Remove phone"
                        >
                            <i data-lucide="x" class="w-3.5 h-3.5"></i>
                        </button>
                    </div>
                @endforeach
            </div>
        </div>

        <div>
            <label for="studio-address" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                Street Address
            </label>
            <textarea
                id="studio-address"
                name="address"
                rows="2"
                maxlength="1000"
                placeholder="482 Mercer Street, Suite 4B — SoHo"
                class="w-full bg-alabaster rounded-xl border border-sand focus:border-ink p-3.5 text-sm text-ink transition-colors outline-none resize-none"
            >{{ old('address', $contact->address) }}</textarea>
        </div>

        <div>
            <label for="studio-location" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                City / Availability Note
            </label>
            <input
                type="text"
                id="studio-location"
                name="location"
                value="{{ old('location', $contact->location) }}"
                maxlength="1000"
                placeholder="New York, NY 10013 • Available Worldwide"
                class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2.5 text-sm text-ink transition-colors outline-none"
            />
        </div>
    </div>

    <!-- Right Column: Social Links & Brand Media -->
    <div class="lg:col-span-5 space-y-8">
        <div class="bg-gallery rounded-2xl border border-sand p-7 sm:p-8 shadow-editorial space-y-5">
            <div class="pb-4 border-b border-sand">
                <span class="text-[10px] uppercase tracking-[0.22em] text-bronze font-semibold block">Channels</span>
                <h3 class="font-serif text-2xl font-light text-ink mt-0.5">Social Links</h3>
            </div>
            @foreach (['instagram' => 'Instagram URL', 'facebook' => 'Facebook URL', 'twitter' => 'twitter URL', 'linkedin' => 'LinkedIn URL'] as $key => $label)
                <div>
                    <label for="social-{{ $key }}" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-1.5">
                        {{ $label }}
                    </label>
                    <input
                        type="url"
                        id="social-{{ $key }}"
                        name="social_links[{{ $key }}]"
                        value="{{ $social[$key] ?? '' }}"
                        placeholder="https://{{ $key }}.com/lumenatelier"
                        class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2 text-sm text-ink transition-colors outline-none"
                    />
                </div>
            @endforeach
        </div>

        <div class="bg-gallery rounded-2xl border border-sand p-7 sm:p-8 shadow-editorial space-y-6">
            <div class="pb-4 border-b border-sand">
                <span class="text-[10px] uppercase tracking-[0.22em] text-bronze font-semibold block">Brand Assets</span>
                <h3 class="font-serif text-2xl font-light text-ink mt-0.5">Logo & Favicon</h3>
            </div>

            <div class="space-y-2.5">
                <label for="logo-input" class="block text-[11px] uppercase tracking-[0.18em] text-graphite">
                    Studio Logo
                </label>
                <div data-preview-container="logo-preview" class="{{ $contact->logo ? 'inline-block' : 'hidden' }} p-3 rounded-xl bg-alabaster border border-sand">
                    <img id="logo-preview" src="{{ $contact->logo ?? '' }}" alt="Studio logo preview" class="h-12 w-auto object-contain" />
                </div>
                <input
                    type="file"
                    id="logo-input"
                    name="logo"
                    accept="image/*"
                    data-image-preview="logo-preview"
                    class="block w-full text-xs text-graphite file:mr-4 file:py-2 file:px-4 file:rounded-full file:border file:border-sand file:text-[11px] file:uppercase file:tracking-[0.16em] file:bg-stone file:text-ink hover:file:border-ink"
                />
                @if ($contact->logo)
                    <label class="inline-flex items-center gap-2 text-xs text-graphite cursor-pointer pt-1">
                        <input type="checkbox" name="remove_logo" value="1" class="accent-ink rounded border-sandDark" />
                        <span>Remove current logo</span>
                    </label>
                @endif
            </div>

            <div class="space-y-2.5">
                <label for="favicon-input" class="block text-[11px] uppercase tracking-[0.18em] text-graphite">
                    Favicon
                </label>
                <div data-preview-container="favicon-preview" class="{{ $contact->favicon ? 'inline-block' : 'hidden' }} p-3 rounded-xl bg-alabaster border border-sand">
                    <img id="favicon-preview" src="{{ $contact->favicon ?? '' }}" alt="Favicon preview" class="h-8 w-8 object-contain" />
                </div>
                <input
                    type="file"
                    id="favicon-input"
                    name="favicon"
                    accept="image/*,.ico"
                    data-image-preview="favicon-preview"
                    class="block w-full text-xs text-graphite file:mr-4 file:py-2 file:px-4 file:rounded-full file:border file:border-sand file:text-[11px] file:uppercase file:tracking-[0.16em] file:bg-stone file:text-ink hover:file:border-ink"
                />
                @if ($contact->favicon)
                    <label class="inline-flex items-center gap-2 text-xs text-graphite cursor-pointer pt-1">
                        <input type="checkbox" name="remove_favicon" value="1" class="accent-ink rounded border-sandDark" />
                        <span>Remove current favicon</span>
                    </label>
                @endif
            </div>

            <button
                type="submit"
                class="w-full inline-flex items-center justify-center gap-3 px-8 py-4 rounded-full bg-ink hover:bg-bronze text-white text-xs uppercase tracking-[0.2em] font-medium transition-colors"
            >
                <span>Save Studio Settings</span>
                <i data-lucide="check" class="w-4 h-4"></i>
            </button>
        </div>
    </div>
</form>
@endsection
