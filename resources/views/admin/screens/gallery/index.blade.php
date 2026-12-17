@extends('admin.layouts.app')

@section('title', 'Gallery Archive — LUMEN ATELIER Admin')
@section('page-kicker', 'Collection & Curated Works')
@section('page-title', 'Photo Gallery')

@section('content')
<!-- Top Filter & Action Bar -->
<section class="bg-gallery rounded-2xl border border-sand p-5 sm:p-6 shadow-editorial flex flex-col xl:flex-row xl:items-center justify-between gap-4">
    <form action="{{ route('admin.gallery.index') }}" method="GET" class="flex flex-wrap items-center gap-3 flex-1">
        <div class="relative flex-1 min-w-[200px] max-w-xs">
            <i data-lucide="search" class="w-4 h-4 text-graphite absolute left-3.5 top-1/2 -translate-y-1/2"></i>
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search title, camera, or category..."
                class="w-full bg-alabaster border border-sand focus:border-ink rounded-full pl-10 pr-4 py-2.5 text-xs sm:text-sm text-ink placeholder-graphite/50 outline-none transition-colors"
            />
        </div>

        <select
            name="service_id"
            aria-label="Filter by category"
            class="bg-alabaster border border-sand focus:border-ink rounded-full px-4 py-2.5 text-xs sm:text-sm text-ink outline-none transition-colors"
        >
            <option value="">All Categories</option>
            @foreach ($services as $service)
                <option value="{{ $service->id }}" @selected((string) request('service_id') === (string) $service->id)>
                    {{ $service->title }}
                </option>
            @endforeach
        </select>

        <select
            name="aspect_ratio"
            aria-label="Filter by aspect ratio"
            class="bg-alabaster border border-sand focus:border-ink rounded-full px-4 py-2.5 text-xs sm:text-sm text-ink outline-none transition-colors"
        >
            <option value="">All Aspect Ratios</option>
            @foreach ($aspectRatios as $key => $ratioMeta)
                <option value="{{ $key }}" @selected(request('aspect_ratio') === $key)>
                    {{ $ratioMeta['label'] }}
                </option>
            @endforeach
        </select>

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

        @if (request()->filled('search') || request()->filled('service_id') || request()->filled('aspect_ratio') || request()->filled('status'))
            <a href="{{ route('admin.gallery.index') }}" class="px-4 py-2.5 rounded-full bg-stone border border-sand hover:border-ink text-[11px] uppercase tracking-[0.18em] font-medium text-ink transition-colors">
                Clear
            </a>
        @endif
    </form>

    <div class="flex flex-wrap items-center gap-3">
        <button
            type="submit"
            form="bulk-delete-galleries-form"
            id="bulk-delete-galleries-btn"
            disabled
            onclick="return confirm('Delete all selected gallery artworks?')"
            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-stone border border-sand text-ink hover:border-ink disabled:opacity-40 disabled:cursor-not-allowed text-[11px] uppercase tracking-[0.18em] font-medium transition-colors"
        >
            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
            <span>Delete Selected</span>
        </button>

        <a
            href="{{ route('admin.gallery.create') }}"
            class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-ink hover:bg-bronze text-white text-[11px] uppercase tracking-[0.18em] font-medium transition-colors"
        >
            <i data-lucide="plus" class="w-3.5 h-3.5"></i>
            <span>Add Artwork</span>
        </a>
    </div>
</section>

<!-- Gallery Archive Table Card -->
<section class="bg-gallery rounded-2xl border border-sand shadow-editorial overflow-hidden">
    <form id="bulk-delete-galleries-form" action="{{ route('admin.gallery.bulk-delete') }}" method="POST">
        @csrf
    </form>

    @if ($galleries->isEmpty())
        <div class="p-12 text-center space-y-3">
            <div class="w-12 h-12 rounded-full bg-alabaster border border-sand mx-auto flex items-center justify-center text-bronze">
                <i data-lucide="images" class="w-5 h-5"></i>
            </div>
            <h3 class="font-serif text-2xl text-ink font-normal">No Gallery Artworks Found</h3>
            <p class="text-xs sm:text-sm text-graphite max-w-md mx-auto">
                Upload curated photographs organized by your Studio Services categories and framed in custom editorial aspect ratios.
            </p>
            <div class="pt-2">
                <a href="{{ route('admin.gallery.create') }}" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-ink text-white text-xs uppercase tracking-[0.18em]">
                    <span>Upload First Artwork</span>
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
                                id="select-all-galleries"
                                aria-label="Select all gallery artworks"
                                class="w-4 h-4 accent-ink rounded border-sandDark cursor-pointer"
                            />
                        </th>
                        <th class="py-4 px-4">Order</th>
                        <th class="py-4 px-4">Artwork</th>
                        <th class="py-4 px-4">Category (Service)</th>
                        <th class="py-4 px-4">Aspect Ratio</th>
                        <th class="py-4 px-4">Technical Notes</th>
                        <th class="py-4 px-4">Status</th>
                        <th class="py-4 pl-4 pr-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sand text-sm">
                    @foreach ($galleries as $item)
                        <tr class="hover:bg-alabaster/60 transition-colors align-middle">
                            <td class="py-4 pl-6 pr-3">
                                <input
                                    type="checkbox"
                                    form="bulk-delete-galleries-form"
                                    name="delIds[]"
                                    value="{{ $item->id }}"
                                    class="gallery-checkbox w-4 h-4 accent-ink rounded border-sandDark cursor-pointer"
                                    aria-label="Select {{ $item->title }}"
                                />
                            </td>
                            <td class="py-4 px-4 font-serif italic text-xl text-bronze">
                                {{ str_pad((string) $item->sort_order, 2, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-16 rounded-lg overflow-hidden bg-stone border border-sand shrink-0 {{ $item->aspectRatioClass() ?: 'h-12' }}">
                                        <img src="{{ $item->imageUrl() }}" alt="{{ $item->title }}" class="w-full h-full object-cover" />
                                    </div>
                                    <div>
                                        <p class="font-medium text-ink">{{ $item->title }}</p>
                                        <p class="text-[11px] text-graphite mt-0.5">#{{ $item->id }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="inline-block px-3 py-1 rounded-full bg-alabaster border border-sand text-[11px] uppercase tracking-[0.14em] text-ink font-medium">
                                    {{ $item->service?->title ?? 'Unassigned' }}
                                </span>
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="inline-block px-3 py-1 rounded-full bg-stone border border-sand text-[11px] uppercase tracking-[0.14em] text-bronze font-semibold">
                                    {{ $item->aspectRatioLabel() }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-xs text-graphite space-y-0.5 max-w-xs">
                                @if ($item->camera)
                                    <p class="text-ink truncate"><span class="text-bronze uppercase tracking-wider text-[10px]">Cam:</span> {{ $item->camera }}</p>
                                @endif
                                @if ($item->lens)
                                    <p class="truncate"><span class="text-bronze uppercase tracking-wider text-[10px]">Lens:</span> {{ $item->lens }}</p>
                                @endif
                                @if (!$item->camera && !$item->lens && !$item->lighting)
                                    <span class="text-graphite/60">—</span>
                                @elseif ($item->lighting)
                                    <p class="truncate"><span class="text-bronze uppercase tracking-wider text-[10px]">Light:</span> {{ $item->lighting }}</p>
                                @endif
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                @if ($item->is_active)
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
                                    href="{{ route('admin.gallery.edit', $item) }}"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-ink hover:bg-bronze text-white text-[11px] uppercase tracking-[0.14em] transition-colors"
                                >
                                    <i data-lucide="pencil" class="w-3 h-3"></i>
                                    <span>Edit</span>
                                </a>
                                <form action="{{ route('admin.gallery.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete artwork {{ addslashes($item->title) }}?')" class="inline">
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

        @if ($galleries->hasPages())
            <div class="px-6 py-4 bg-alabaster border-t border-sand">
                {{ $galleries->withQueryString()->links() }}
            </div>
        @endif
    @endif
</section>
@endsection
