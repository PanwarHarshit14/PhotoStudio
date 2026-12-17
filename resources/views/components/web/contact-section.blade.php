@php
    $studioEmail = $contact?->email ?: 'bookings@lumenatelier.studio';
    $studioPhones = !empty($contact?->phones) ? array_values(array_filter($contact->phones)) : ['+1 (212) 555-0194'];
    $studioAddress = $contact?->address ?: '482 Mercer Street, Suite 4B — SoHo';
    $studioLocation = $contact?->location ?: 'New York, NY 10013 • Available Worldwide';
    $socialLinks = !empty($contact?->social_links) ? array_filter($contact->social_links) : [];
    $bookingServices = \Illuminate\Support\Facades\Schema::hasTable('services')
        ? \App\Models\Service::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get()
        : collect();
    $selectedServiceId = old('service_id', $bookingServices->first()?->id);
    $enquirySuccess = session('enquiry_success');
@endphp

<section id="contact" class="bg-gallery py-24 sm:py-32 border-t border-sand">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-14 lg:gap-16">
            
            <!-- Left Column (5 Cols): Studio Details -->
            <div data-gsap="contact-info" class="lg:col-span-5 space-y-10">
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-[1px] bg-bronze"></span>
                        <span class="text-[11px] uppercase tracking-[0.25em] text-bronze font-semibold">04 / Contact & Booking</span>
                    </div>
                    <h2 class="font-serif text-4xl sm:text-5xl font-light text-ink leading-[1.12]">
                        Commission Your <span class="italic font-normal text-bronze">Next Story.</span>
                    </h2>
                    <p class="text-graphite text-sm sm:text-base font-light leading-relaxed">
                        Share your project timeline, deliverables, and visual references. Our studio producer responds within 24 hours with a tailored treatment and call sheet estimate.
                    </p>
                </div>

                <!-- Direct Contact Information -->
                <div class="space-y-6 pt-2 border-t border-sand">
                    <div class="pt-4">
                        <p class="text-[10px] uppercase tracking-[0.22em] text-bronze font-semibold">Studio Email</p>
                        <a href="mailto:{{ $studioEmail }}" class="text-base text-ink hover:text-bronze transition-colors mt-1 inline-block">
                            {{ $studioEmail }}
                        </a>
                    </div>

                    <div>
                        <p class="text-[10px] uppercase tracking-[0.22em] text-bronze font-semibold">Direct Phone</p>
                        <div class="mt-1 space-y-1">
                            @foreach ($studioPhones as $phone)
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="block text-base text-ink hover:text-bronze transition-colors">
                                    {{ $phone }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <p class="text-[10px] uppercase tracking-[0.22em] text-bronze font-semibold">Studio Location</p>
                        <p class="text-base text-ink mt-1">{{ $studioAddress }}</p>
                        <p class="text-xs text-graphite mt-0.5">{{ $studioLocation }}</p>
                    </div>

                    <div>
                        <p class="text-[10px] uppercase tracking-[0.22em] text-bronze font-semibold">Working Hours</p>
                        <p class="text-sm text-graphite mt-1">Monday – Saturday, 9:00 AM – 6:30 PM EST</p>
                    </div>
                </div>

                <!-- Minimal Social Links -->
                <div class="pt-6 border-t border-sand flex flex-wrap items-center gap-6 text-xs uppercase tracking-[0.2em] text-graphite">
                    @if (!empty($socialLinks))
                        @foreach ($socialLinks as $platform => $url)
                            <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="hover:text-ink transition-colors">
                                {{ ucfirst($platform) }}
                            </a>
                        @endforeach
                    @else
                        <a href="{{ $contact->social_links['instagram'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="hover:text-ink transition-colors">Instagram</a>
                        <a href="{{ $contact->social_links['facebook'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="hover:text-ink transition-colors">Facebook</a>
                        <a href="{{ $contact->social_links['twitter'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="hover:text-ink transition-colors">Twitter</a>
                        <a href="{{ $contact->social_links['linkedin'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="hover:text-ink transition-colors">LinkedIn</a>
                    @endif
                </div>
            </div>

            <!-- Right Column (7 Cols): Framed Warm Alabaster Booking Card -->
            <div data-gsap="contact-card" class="lg:col-span-7">
                <div class="bg-alabaster rounded-2xl border border-sand p-8 sm:p-12 shadow-editorial">
                    <div class="pb-6 mb-8 border-b border-sand">
                        <h3 class="font-serif text-3xl text-ink font-normal">Shoot Inquiry Brief</h3>
                        <p class="text-xs text-graphite mt-1">Select a service below and share your preferred production dates.</p>
                    </div>

                    <div id="booking-error-alert" class="{{ $errors->any() ? '' : 'hidden' }} mb-6 p-4 rounded-xl bg-white border border-ink/25 text-xs text-ink space-y-1">
                        <p class="font-medium uppercase tracking-[0.16em] text-[10px] text-bronze">Please review your brief</p>
                        <p id="booking-error-message">{{ $errors->first() }}</p>
                    </div>

                    <form id="booking-form" action="{{ route('contact.mail') }}" method="POST" class="space-y-8" onsubmit="handleBookingSubmit(event)">
                        @csrf
                        <x-honeypot />

                        <!-- Interactive Pill Selector for Service Needed -->
                        <div class="space-y-3">
                            <label class="block text-[11px] uppercase tracking-[0.2em] text-bronze font-semibold">
                                Service Needed *
                            </label>
                            <input type="hidden" id="selected-service-input" name="service_id" value="{{ $selectedServiceId }}">
                            <div id="service-pills" class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                                @forelse ($bookingServices as $serviceOption)
                                    @php $isActiveService = (string) $selectedServiceId === (string) $serviceOption->id; @endphp
                                    <button
                                        type="button"
                                        data-service="{{ $serviceOption->title }}"
                                        data-service-id="{{ $serviceOption->id }}"
                                        class="service-pill py-2.5 px-3 rounded-full text-[11px] font-medium uppercase tracking-wider border transition-all duration-200 {{ $isActiveService ? 'bg-ink text-white border-ink hover:text-white' : 'bg-white text-graphite border-sand hover:border-ink hover:text-ink' }}">
                                        {{ $serviceOption->title }}
                                    </button>
                                @empty
                                    @foreach (['Product Shoot', 'Company Shoot', 'Video Making', 'Full Campaign'] as $fallbackTitle)
                                        <button
                                            type="button"
                                            data-service="{{ $fallbackTitle }}"
                                            data-service-id=""
                                            class="service-pill py-2.5 px-3 rounded-full text-[11px] font-medium uppercase tracking-wider border transition-all duration-200 {{ $loop->first ? 'bg-ink text-white border-ink hover:text-white' : 'bg-white text-graphite border-sand hover:border-ink hover:text-ink' }}">
                                            {{ $fallbackTitle }}
                                        </button>
                                    @endforeach
                                @endforelse
                            </div>
                            <p data-error-for="service_id" class="text-xs text-red-700 {{ $errors->has('service_id') ? '' : 'hidden' }}">@error('service_id'){{ $message }}@enderror</p>
                        </div>

                        <!-- Clean Bottom-Border-Only Inputs -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                            <div>
                                <label for="client-name" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">Your Name *</label>
                                <input 
                                    type="text" 
                                    id="client-name" 
                                    name="name"
                                    value="{{ old('name') }}"
                                    required 
                                    minlength="2"
                                    maxlength="120"
                                    placeholder="Elena Rostova"
                                    class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2.5 text-sm text-ink placeholder-graphite/40 transition-colors outline-none"
                                />
                                <p data-error-for="name" class="mt-1.5 text-xs text-red-700 {{ $errors->has('name') ? '' : 'hidden' }}">@error('name'){{ $message }}@enderror</p>
                            </div>

                            <div>
                                <label for="client-email" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">Email Address *</label>
                                <input 
                                    type="email" 
                                    id="client-email" 
                                    name="email"
                                    value="{{ old('email') }}"
                                    required 
                                    maxlength="255"
                                    placeholder="elena@maisonatelier.com"
                                    class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2.5 text-sm text-ink placeholder-graphite/40 transition-colors outline-none"
                                />
                                <p data-error-for="email" class="mt-1.5 text-xs text-red-700 {{ $errors->has('email') ? '' : 'hidden' }}">@error('email'){{ $message }}@enderror</p>
                            </div>

                            <div>
                                <label for="client-phone" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">Phone Number *</label>
                                <input 
                                    type="tel" 
                                    id="client-phone" 
                                    name="phone"
                                    value="{{ old('phone') }}"
                                    required 
                                    minlength="7"
                                    maxlength="25"
                                    pattern="[0-9+\-\s().]{7,25}"
                                    placeholder="+1 (212) 555-0194"
                                    class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2.5 text-sm text-ink placeholder-graphite/40 transition-colors outline-none"
                                />
                                <p data-error-for="phone" class="mt-1.5 text-xs text-red-700 {{ $errors->has('phone') ? '' : 'hidden' }}">@error('phone'){{ $message }}@enderror</p>
                            </div>

                            <div>
                                <label for="client-company" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">Brand / Company</label>
                                <input 
                                    type="text" 
                                    id="client-company" 
                                    name="company_name"
                                    value="{{ old('company_name') }}"
                                    maxlength="120"
                                    placeholder="Maison Atelier"
                                    class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2.5 text-sm text-ink placeholder-graphite/40 transition-colors outline-none"
                                />
                                <p data-error-for="company_name" class="mt-1.5 text-xs text-red-700 {{ $errors->has('company_name') ? '' : 'hidden' }}">@error('company_name'){{ $message }}@enderror</p>
                            </div>

                            <div class="sm:col-span-2">
                                <label for="shoot-date" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">Preferred Shoot Date *</label>
                                <input 
                                    type="date" 
                                    id="shoot-date" 
                                    name="shoot_date"
                                    value="{{ old('shoot_date') }}"
                                    min="{{ date('Y-m-d') }}"
                                    required 
                                    class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2.5 text-sm text-ink transition-colors outline-none"
                                />
                                <p data-error-for="shoot_date" class="mt-1.5 text-xs text-red-700 {{ $errors->has('shoot_date') ? '' : 'hidden' }}">@error('shoot_date'){{ $message }}@enderror</p>
                            </div>
                        </div>

                        <!-- Project Brief Textarea -->
                        <div>
                            <label for="project-brief" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">Project Brief & Creative Direction *</label>
                            <textarea 
                                id="project-brief" 
                                name="messages"
                                rows="4" 
                                required 
                                minlength="10"
                                maxlength="2000"
                                placeholder="Share your deliverable goals, number of SKUs or scenes, and desired visual mood..."
                                class="w-full bg-white rounded-xl border border-sand focus:border-ink p-4 text-sm text-ink placeholder-graphite/40 transition-colors outline-none resize-none"
                            >{{ old('messages') }}</textarea>
                            <p data-error-for="messages" class="mt-1.5 text-xs text-red-700 {{ $errors->has('messages') ? '' : 'hidden' }}">@error('messages'){{ $message }}@enderror</p>
                        </div>

                        <!-- Submit Row -->
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-2">
                            <span class="text-xs text-graphite">Response guaranteed within 24 business hours.</span>
                            <button 
                                type="submit" 
                                id="booking-submit-btn"
                                class="inline-flex items-center justify-center gap-3 px-9 py-4 rounded-full bg-ink hover:bg-bronze disabled:opacity-60 text-white text-xs uppercase tracking-[0.2em] font-medium transition-all duration-300">
                                <span id="booking-submit-label">Send Inquiry</span>
                                <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </form>

                    <!-- Elegant Inline Confirmation State -->
                    <div id="booking-confirmation" class="{{ $enquirySuccess ? '' : 'hidden' }} mt-8 p-6 rounded-xl bg-white border border-bronze/50 flex items-start gap-4">
                        <div class="w-10 h-10 rounded-full bg-alabaster border border-bronze/40 text-bronze flex items-center justify-center shrink-0">
                            <i data-lucide="check" class="w-5 h-5"></i>
                        </div>
                        <div class="space-y-1">
                            <h4 class="font-serif text-2xl text-ink">Inquiry Received</h4>
                            <p id="confirmation-summary" class="text-xs sm:text-sm text-graphite leading-relaxed">
                                @if ($enquirySuccess)
                                    Thank you, <strong class="text-ink font-medium">{{ $enquirySuccess['name'] }}</strong>. Your inquiry for a <strong class="text-bronze font-medium">{{ $enquirySuccess['service_name'] ?? $enquirySuccess['service_type'] ?? '' }}</strong> on <strong class="text-ink font-medium">{{ $enquirySuccess['shoot_date'] }}</strong> has been received. We will send a tailored treatment to <span class="underline">{{ $enquirySuccess['email'] }}</span> shortly.
                                @endif
                            </p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>
