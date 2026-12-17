@extends('admin.layouts.app')

@section('title', 'Enquiries — LUMEN ATELIER Admin')
@section('page-kicker', 'Client Inquiries')
@section('page-title', 'Shoot Enquiries')

@section('content')
<!-- Top Filter & Action Bar -->
<section class="bg-gallery rounded-2xl border border-sand p-5 sm:p-6 shadow-editorial flex flex-col lg:flex-row lg:items-center justify-between gap-4">
    <form action="{{ route('admin.enquiry.index') }}" method="GET" class="flex flex-wrap items-center gap-3 flex-1">
        <div class="relative flex-1 min-w-[210px] max-w-sm">
            <i data-lucide="search" class="w-4 h-4 text-graphite absolute left-3.5 top-1/2 -translate-y-1/2"></i>
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search name, email, brand, or brief..."
                class="w-full bg-alabaster border border-sand focus:border-ink rounded-full pl-10 pr-4 py-2.5 text-xs sm:text-sm text-ink placeholder-graphite/50 outline-none transition-colors"
            />
        </div>

        <select
            name="service_id"
            aria-label="Filter by service"
            class="bg-alabaster border border-sand focus:border-ink rounded-full px-4 py-2.5 text-xs sm:text-sm text-ink outline-none transition-colors"
        >
            <option value="">All Services</option>
            @foreach ($services as $serviceOption)
                <option value="{{ $serviceOption->id }}" @selected((string) request('service_id') === (string) $serviceOption->id)>
                    {{ $serviceOption->title }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="px-5 py-2.5 rounded-full bg-ink hover:bg-bronze text-white text-[11px] uppercase tracking-[0.18em] font-medium transition-colors">
            Filter
        </button>

        @if (request()->filled('search') || request()->filled('service_id'))
            <a href="{{ route('admin.enquiry.index') }}" class="px-4 py-2.5 rounded-full bg-stone border border-sand hover:border-ink text-[11px] uppercase tracking-[0.18em] font-medium text-ink transition-colors">
                Clear
            </a>
        @endif
    </form>

    <div class="flex items-center gap-3">
        <span class="text-xs text-graphite">
            Total: <strong class="text-ink font-medium">{{ $enquiries->total() }}</strong>
        </span>
        <button
            type="submit"
            form="bulk-delete-form"
            id="bulk-delete-btn"
            disabled
            onclick="return confirm('Delete all selected enquiries? This action cannot be undone.')"
            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-stone border border-sand text-ink hover:border-ink disabled:opacity-40 disabled:cursor-not-allowed text-[11px] uppercase tracking-[0.18em] font-medium transition-colors"
        >
            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
            <span>Delete Selected</span>
        </button>
    </div>
</section>

<!-- Enquiries Table Card -->
<section class="bg-gallery rounded-2xl border border-sand shadow-editorial overflow-hidden">
    <form id="bulk-delete-form" action="{{ route('admin.enquiry.bulk-delete') }}" method="POST">
        @csrf
    </form>

    @if ($enquiries->isEmpty())
        <div class="p-12 text-center space-y-3">
            <div class="w-12 h-12 rounded-full bg-alabaster border border-sand mx-auto flex items-center justify-center text-bronze">
                <i data-lucide="inbox" class="w-5 h-5"></i>
            </div>
            <h3 class="font-serif text-2xl text-ink font-normal">No Enquiries Found</h3>
            <p class="text-xs sm:text-sm text-graphite max-w-md mx-auto">
                @if (request()->filled('search') || request()->filled('service_id'))
                    No client enquiries matched your current filters.
                @else
                    Shoot enquiries submitted from the public booking form will appear here.
                @endif
            </p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-alabaster border-b border-sand text-[10px] uppercase tracking-[0.2em] text-bronze font-semibold">
                        <th class="py-4 pl-6 pr-3 w-10">
                            <input
                                type="checkbox"
                                id="select-all-enquiries"
                                aria-label="Select all enquiries"
                                class="w-4 h-4 accent-ink rounded border-sandDark cursor-pointer"
                            />
                        </th>
                        <th class="py-4 px-4">Client</th>
                        <th class="py-4 px-4">Service & Shoot Date</th>
                        <th class="py-4 px-4">Contact</th>
                        <th class="py-4 px-4">Project Brief</th>
                        <th class="py-4 px-4 whitespace-nowrap">Received</th>
                        <th class="py-4 pl-4 pr-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sand text-sm">
                    @foreach ($enquiries as $enquiry)
                        <tr class="hover:bg-alabaster/60 transition-colors align-top">
                            <td class="py-4 pl-6 pr-3">
                                <input
                                    type="checkbox"
                                    form="bulk-delete-form"
                                    name="delIds[]"
                                    value="{{ $enquiry->id }}"
                                    class="enquiry-checkbox w-4 h-4 accent-ink rounded border-sandDark cursor-pointer mt-1"
                                    aria-label="Select enquiry from {{ $enquiry->name }}"
                                />
                            </td>
                            <td class="py-4 px-4">
                                <p class="font-medium text-ink">{{ $enquiry->name }}</p>
                                @if ($enquiry->company_name)
                                    <p class="text-xs text-bronze mt-0.5">{{ $enquiry->company_name }}</p>
                                @endif
                                <p class="text-[11px] text-graphite mt-0.5">#{{ $enquiry->id }}</p>
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap space-y-1.5">
                                <span class="inline-block px-3 py-1 rounded-full bg-stone border border-sand text-[10px] uppercase tracking-[0.16em] text-ink font-medium">
                                    {{ $enquiry->service?->title ?? '—' }}
                                </span>
                                <p class="text-xs text-graphite">
                                    Shoot: <span class="text-ink font-medium">{{ $enquiry->shoot_date?->format('M d, Y') ?? '—' }}</span>
                                </p>
                            </td>
                            <td class="py-4 px-4 space-y-1 text-xs">
                                <a href="mailto:{{ $enquiry->email }}" class="block text-bronze hover:underline">
                                    {{ $enquiry->email }}
                                </a>
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $enquiry->phone) }}" class="block text-graphite hover:text-ink">
                                    {{ $enquiry->phone }}
                                </a>
                            </td>
                            <td class="py-4 px-4 max-w-md">
                                <p class="text-xs sm:text-sm text-graphite leading-relaxed line-clamp-3 whitespace-pre-line">{{ $enquiry->messages }}</p>
                                <button
                                    type="button"
                                    data-enquiry-view
                                    data-enquiry-name="{{ $enquiry->name }}"
                                    data-enquiry-company="{{ $enquiry->company_name ?? '—' }}"
                                    data-enquiry-service="{{ $enquiry->service?->title ?? '—' }}"
                                    data-enquiry-shoot-date="{{ $enquiry->shoot_date?->format('M d, Y') ?? '—' }}"
                                    data-enquiry-email="{{ $enquiry->email }}"
                                    data-enquiry-phone="{{ $enquiry->phone }}"
                                    data-enquiry-date="{{ $enquiry->created_at?->format('M d, Y • h:i A') ?? '' }}"
                                    data-enquiry-message="{{ $enquiry->messages }}"
                                    class="mt-1.5 text-[10px] uppercase tracking-[0.18em] text-bronze hover:text-ink font-semibold"
                                >
                                    View Full Brief →
                                </button>
                            </td>
                            <td class="py-4 px-4 text-xs text-graphite whitespace-nowrap">
                                {{ $enquiry->created_at?->format('M d, Y') }}
                                <span class="block text-[11px] text-graphite/70">{{ $enquiry->created_at?->format('h:i A') }}</span>
                            </td>
                            <td class="py-4 pl-4 pr-6 text-right">
                                <form action="{{ route('admin.enquiry.destroy', $enquiry) }}" method="POST" onsubmit="return confirm('Delete enquiry from {{ addslashes($enquiry->name) }}?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        aria-label="Delete enquiry"
                                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-stone border border-sand hover:border-ink text-[11px] uppercase tracking-[0.14em] text-ink transition-colors"
                                    >
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        <span>Delete</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($enquiries->hasPages())
            <div class="px-6 py-4 bg-alabaster border-t border-sand">
                {{ $enquiries->withQueryString()->links() }}
            </div>
        @endif
    @endif
</section>

<!-- Enquiry Brief Detail Modal -->
<div id="enquiry-detail-modal" class="fixed inset-0 z-50 hidden bg-ink/40 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="max-w-xl w-full bg-gallery rounded-2xl border border-sand shadow-editorial overflow-hidden">
        <div class="px-6 py-5 bg-alabaster border-b border-sand flex items-center justify-between">
            <div>
                <p id="modal-enquiry-service" class="text-[10px] uppercase tracking-[0.22em] text-bronze font-semibold"></p>
                <h3 id="modal-enquiry-name" class="font-serif text-2xl text-ink mt-0.5"></h3>
            </div>
            <button type="button" id="close-enquiry-modal" aria-label="Close modal" class="w-9 h-9 rounded-full bg-white border border-sand hover:border-ink flex items-center justify-center text-ink">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div class="p-6 space-y-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs pb-4 border-b border-sand">
                <div>
                    <span class="block text-[10px] uppercase tracking-[0.18em] text-bronze">Email</span>
                    <span id="modal-enquiry-email" class="text-ink font-medium break-all"></span>
                </div>
                <div>
                    <span class="block text-[10px] uppercase tracking-[0.18em] text-bronze">Phone</span>
                    <span id="modal-enquiry-phone" class="text-ink font-medium"></span>
                </div>
                <div>
                    <span class="block text-[10px] uppercase tracking-[0.18em] text-bronze">Brand / Company</span>
                    <span id="modal-enquiry-company" class="text-ink font-medium"></span>
                </div>
                <div>
                    <span class="block text-[10px] uppercase tracking-[0.18em] text-bronze">Preferred Shoot Date</span>
                    <span id="modal-enquiry-shoot-date" class="text-ink font-medium"></span>
                </div>
            </div>
            <div class="bg-alabaster rounded-xl border border-sand p-4">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] uppercase tracking-[0.18em] text-bronze font-semibold">Project Brief</span>
                    <span id="modal-enquiry-date" class="text-[11px] text-graphite"></span>
                </div>
                <p id="modal-enquiry-message" class="text-sm text-ink leading-relaxed whitespace-pre-line"></p>
            </div>
        </div>
    </div>
</div>
@endsection
