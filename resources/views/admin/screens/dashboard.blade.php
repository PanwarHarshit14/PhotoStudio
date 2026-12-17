@extends('admin.layouts.app')

@section('title', 'Dashboard — LUMEN ATELIER Admin')
@section('page-kicker', 'Overview')
@section('page-title', 'Studio Dashboard')

@section('content')
<!-- Welcome Banner -->
<section class="bg-gallery rounded-2xl border border-sand p-7 sm:p-10 shadow-editorial flex flex-col lg:flex-row lg:items-center justify-between gap-6">
    <div class="space-y-2.5 max-w-2xl">
        <div class="inline-flex items-center gap-3">
            <span class="w-7 h-[1px] bg-bronze"></span>
            <span class="text-[11px] uppercase tracking-[0.24em] text-bronze font-semibold">Authenticated Session</span>
        </div>
        <h2 class="font-serif text-3xl sm:text-4xl font-light text-ink">
            Welcome back, <span class="italic font-normal text-bronze">{{ $admin?->name ?? 'Administrator' }}</span>.
        </h2>
        <p class="text-sm text-graphite font-light leading-relaxed">
            Review incoming client shoot enquiries, update public studio contact settings, and manage your administrator credentials.
        </p>
    </div>

    <div class="flex flex-wrap items-center gap-3 shrink-0">
        <a href="{{ route('admin.enquiry.index') }}"
           class="inline-flex items-center gap-2.5 px-6 py-3 rounded-full bg-ink hover:bg-bronze text-white text-xs uppercase tracking-[0.18em] font-medium transition-colors">
            <i data-lucide="inbox" class="w-4 h-4"></i>
            <span>View Enquiries</span>
        </a>
        <a href="{{ route('admin.contact.index') }}"
           class="inline-flex items-center gap-2.5 px-6 py-3 rounded-full bg-stone border border-sand hover:border-bronze text-ink text-xs uppercase tracking-[0.18em] font-medium transition-colors">
            <i data-lucide="sliders-horizontal" class="w-4 h-4"></i>
            <span>Studio Settings</span>
        </a>
    </div>
</section>

<!-- Recent Enquiries -->
<section class="bg-gallery rounded-2xl border border-sand p-7 space-y-5 shadow-editorial">
    <div class="flex items-center justify-between border-b border-sand pb-4">
        <div>
            <p class="text-[10px] uppercase tracking-[0.22em] text-bronze font-semibold">Latest Submissions</p>
            <h3 class="font-serif text-2xl text-ink font-normal mt-0.5">Recent Enquiries</h3>
        </div>
        <a href="{{ route('admin.enquiry.index') }}" class="text-xs uppercase tracking-[0.18em] text-bronze hover:text-ink transition-colors">
            View All →
        </a>
    </div>

    @if ($recentEnquiries->isEmpty())
        <p class="text-xs sm:text-sm text-graphite py-6 text-center">
            No enquiries received yet.
        </p>
    @else
        <div class="divide-y divide-sand">
            @foreach ($recentEnquiries as $item)
                <div class="py-3.5 flex items-start justify-between gap-4">
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-ink truncate">
                            {{ $item->name }}
                            <span class="ml-2 text-[10px] uppercase tracking-[0.14em] text-bronze font-semibold">{{ $item->service?->title ?? '—' }}</span>
                        </p>
                        <p class="text-xs text-graphite truncate">{{ $item->email }} • {{ $item->phone }} • Shoot: {{ $item->shoot_date?->format('M d, Y') }}</p>
                    </div>
                    <span class="text-[11px] text-graphite whitespace-nowrap">{{ $item->created_at?->diffForHumans() }}</span>
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection
