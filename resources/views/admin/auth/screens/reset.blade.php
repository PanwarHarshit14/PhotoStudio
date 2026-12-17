@extends('admin.auth.layouts.app')

@section('title', 'Reset Password — LUMEN ATELIER')

@section('content')
<div class="space-y-2 pb-6 mb-8 border-b border-sand">
    <span class="text-[10px] uppercase tracking-[0.24em] text-bronze font-semibold block">
        Step 03 / New Credentials
    </span>
    <h2 class="font-serif text-3xl sm:text-4xl font-light text-ink">
        Set a <span class="italic font-normal text-bronze">New Password</span>
    </h2>
    <p class="text-xs text-graphite font-light leading-relaxed">
        Choose a strong password of at least 6 characters for <strong class="text-ink font-medium">{{ session('verified_email') }}</strong>.
    </p>
</div>

<form action="{{ route('admin.reset-password.post') }}" method="POST" class="space-y-7">
    @csrf

    <div>
        <label for="password" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
            New Password *
        </label>
        <div class="relative">
            <input
                type="password"
                id="password"
                name="password"
                required
                minlength="6"
                autofocus
                autocomplete="new-password"
                placeholder="••••••••"
                class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink pl-0 pr-9 py-2.5 text-sm text-ink placeholder-graphite/40 transition-colors outline-none"
            />
            <button
                type="button"
                data-toggle-password="password"
                aria-label="Toggle password visibility"
                class="absolute right-0 top-1/2 -translate-y-1/2 p-1.5 text-graphite hover:text-ink transition-colors"
            >
                <i data-lucide="eye" class="w-4 h-4"></i>
            </button>
        </div>
    </div>

    <div>
        <label for="password_confirmation" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
            Confirm New Password *
        </label>
        <div class="relative">
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                required
                minlength="6"
                autocomplete="new-password"
                placeholder="••••••••"
                class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink pl-0 pr-9 py-2.5 text-sm text-ink placeholder-graphite/40 transition-colors outline-none"
            />
            <button
                type="button"
                data-toggle-password="password_confirmation"
                aria-label="Toggle password confirmation visibility"
                class="absolute right-0 top-1/2 -translate-y-1/2 p-1.5 text-graphite hover:text-ink transition-colors"
            >
                <i data-lucide="eye" class="w-4 h-4"></i>
            </button>
        </div>
    </div>

    <div class="space-y-4 pt-2">
        <button
            type="submit"
            class="w-full inline-flex items-center justify-center gap-3 px-8 py-4 rounded-full bg-ink hover:bg-bronze text-white text-xs uppercase tracking-[0.2em] font-medium transition-all duration-300"
        >
            <span>Update Password</span>
            <i data-lucide="check" class="w-4 h-4"></i>
        </button>

        <div class="text-center">
            <a href="{{ route('admin.login') }}" class="inline-flex items-center gap-1.5 text-[11px] uppercase tracking-[0.18em] text-graphite hover:text-ink transition-colors">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Cancel & Sign In</span>
            </a>
        </div>
    </div>
</form>
@endsection
