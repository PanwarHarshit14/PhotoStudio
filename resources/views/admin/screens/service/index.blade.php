@extends('admin.layouts.app')

@section('title', 'Services — LUMEN ATELIER Admin')
@section('page-kicker', 'Capabilities & Gallery Categories')
@section('page-title', 'Studio Services')

@section('content')
<!-- Top Filter & Action Bar -->
<section class="bg-gallery rounded-2xl border border-sand p-5 sm:p-6 shadow-editorial flex flex-col lg:flex-row lg:items-center justify-between gap-4">
    <form action="{{ route('admin.service.index') }}" method="GET" class="flex flex-wrap items-center gap-3 flex-1">
        <div class="relative flex-1 min-w-[200px] max-w-sm">
            <i data-lucide="search" class="w-4 h-4 text-graphite absolute left-3.5 top-1/2 -translate-y-1/2"></i>
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search service title, subtitle, or details..."
                class="w-full bg-alabaster border border-sand focus:border-ink rounded-full pl-10 pr-4 py-2.5 text-xs sm:text-sm text-ink placeholder-graphite/50 outline-none transition-colors"
            />
        </div>

        <select
            name="status"
            aria-label="Filter by status"
            class="bg-alabaster border border-sand focus:border-ink rounded-full px-4 py-2.5 text-xs sm:text-sm text-ink outline-none transition-colors"
        >
            <option value="">All Status</option>
            <option value="active" @selected(request('status') === 'active')>Active</option>
            <option value="inactive" @selected(request('status') === 'inactive')>Hidden</option>
        </select>

        <button type="submit" class="px-5 py-2.5 rounded-full bg-ink hover:bg-bronze text-white text-[11px] uppercase tracking-[0.18em] font-medium transition-colors">
            Filter
        </button>

        @if (request()->filled('search') || request()->filled('status'))
            <a href="{{ route('admin.service.index') }}" class="px-4 py-2.5 rounded-full bg-stone border border-sand hover:border-ink text-[11px] uppercase tracking-[0.18em] font-medium text-ink transition-colors">
                Clear
            </a>
        @endif
    </form>

    <div class="flex flex-wrap items-center gap-3">
        <button
            type="submit"
            form="bulk-delete-services-form"
            id="bulk-delete-services-btn"
            disabled
            onclick="return confirm('Delete all selected services?')"
            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-stone border border-sand text-ink hover:border-ink disabled:opacity-40 disabled:cursor-not-allowed text-[11px] uppercase tracking-[0.18em] font-medium transition-colors"
        >
            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
            <span>Delete Selected</span>
        </button>

        <a
            href="{{ route('admin.service.create') }}"
            class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-ink hover:bg-bronze text-white text-[11px] uppercase tracking-[0.18em] font-medium transition-colors"
        >
            <i data-lucide="plus" class="w-3.5 h-3.5"></i>
            <span>Add Service</span>
        </a>
    </div>
</section>

<!-- Services Table Card -->
<section class="bg-gallery rounded-2xl border border-sand shadow-editorial overflow-hidden">
    <form id="bulk-delete-services-form" action="{{ route('admin.service.bulk-delete') }}" method="POST">
        @csrf
    </form>

    @if ($services->isEmpty())
        <div class="p-12 text-center space-y-3">
            <div class="w-12 h-12 rounded-full bg-alabaster border border-sand mx-auto flex items-center justify-center text-bronze">
                <i data-lucide="camera" class="w-5 h-5"></i>
            </div>
            <h3 class="font-serif text-2xl text-ink font-normal">No Services Found</h3>
            <p class="text-xs sm:text-sm text-graphite max-w-md mx-auto">
                Add studio services here. These services also serve as categories for your Gallery archive.
            </p>
            <div class="pt-2">
                <a href="{{ route('admin.service.create') }}" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-ink text-white text-xs uppercase tracking-[0.18em]">
                    <span>Create First Service</span>
                </a>
            </div>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-alabaster border-b border-sand text-[10px] uppercase tracking-[0.2em] text-bronze font-semibold">
                        <th class="py-4 pl-6 pr-3 w-10">
                            <input
                                type="checkbox"
                                id="select-all-services"
                                aria-label="Select all services"
                                class="w-4 h-4 accent-ink rounded border-sandDark cursor-pointer"
                            />
                        </th>
                        <th class="py-4 px-4">Order</th>
                        <th class="py-4 px-4">Service</th>
                        <th class="py-4 px-4">Summary & Details</th>
                        <th class="py-4 px-4">Status</th>
                        <th class="py-4 pl-4 pr-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sand text-sm">
                    @foreach ($services as $service)
                        <tr class="hover:bg-alabaster/60 transition-colors align-top">
                            <td class="py-4 pl-6 pr-3">
                                <input
                                    type="checkbox"
                                    form="bulk-delete-services-form"
                                    name="delIds[]"
                                    value="{{ $service->id }}"
                                    class="service-checkbox w-4 h-4 accent-ink rounded border-sandDark cursor-pointer mt-1"
                                    aria-label="Select {{ $service->title }}"
                                />
                            </td>
                            <td class="py-4 px-4 font-serif italic text-xl text-bronze">
                                {{ str_pad((string) $service->sort_order, 2, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-16 h-12 rounded-lg overflow-hidden bg-stone border border-sand shrink-0">
                                        <img src="{{ $service->imageUrl() }}" alt="{{ $service->title }}" class="w-full h-full object-cover" />
                                    </div>
                                    <div>
                                        <p class="font-medium text-ink">{{ $service->title }}</p>
                                        @if ($service->subtitle)
                                            <p class="text-[11px] uppercase tracking-[0.16em] text-graphite mt-0.5">{{ $service->subtitle }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4 max-w-md space-y-1">
                                <p class="text-xs sm:text-sm text-ink line-clamp-2">{{ $service->short_description }}</p>
                                <p class="text-xs text-graphite line-clamp-2">{{ $service->details }}</p>
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                @if ($service->is_active)
                                    <span class="inline-block px-3 py-1 rounded-full bg-alabaster border border-bronze/40 text-[10px] uppercase tracking-[0.16em] text-bronze font-semibold">
                                        Active
                                    </span>
                                @else
                                    <span class="inline-block px-3 py-1 rounded-full bg-stone border border-sand text-[10px] uppercase tracking-[0.16em] text-graphite font-medium">
                                        Hidden
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 pl-4 pr-6 text-right whitespace-nowrap space-x-2">
                                <a
                                    href="{{ route('admin.service.edit', $service) }}"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-ink hover:bg-bronze text-white text-[11px] uppercase tracking-[0.14em] transition-colors"
                                >
                                    <i data-lucide="pencil" class="w-3 h-3"></i>
                                    <span>Edit</span>
                                </a>
                                <form action="{{ route('admin.service.destroy', $service) }}" method="POST" onsubmit="return confirm('Delete service {{ addslashes($service->title) }}?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-stone border border-sand hover:border-ink text-[11px] uppercase tracking-[0.14em] text-ink transition-colors"
                                    >
                                        <i data-lucide="trash-2" class="w-3 h-3"></i>
                                        <span>Delete</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($services->hasPages())
            <div class="px-6 py-4 bg-alabaster border-t border-sand">
                {{ $services->withQueryString()->links() }}
            </div>
        @endif
    @endif
</section>
@endsection
