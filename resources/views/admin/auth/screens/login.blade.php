@extends('admin.auth.layouts.app')

@section('title', 'Admin Sign In — LUMEN ATELIER')

@section('content')
<div class="space-y-2 pb-6 mb-8 border-b border-sand">
    <span class="text-[10px] uppercase tracking-[0.24em] text-bronze font-semibold block">
        Administrator Access
    </span>
    <h2 class="font-serif text-3xl sm:text-4xl font-light text-ink">
        Sign In to <span class="italic font-normal text-bronze">Studio Panel</span>
    </h2>
    <p class="text-xs text-graphite font-light">
        Enter your studio username and password to continue.
    </p>
</div>

<form action="{{ route('admin.login.post') }}" method="POST" class="space-y-7">
    @csrf

    <div>
        <label for="username" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
            Username *
        </label>
        <input
            type="text"
            id="username"
            name="username"
            value="{{ old('username') }}"
            required
            autofocus
            autocomplete="username"
            placeholder="Admin"
            class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2.5 text-sm text-ink placeholder-graphite/40 transition-colors outline-none"
        />
    </div>

    <div>
        <div class="flex items-center justify-between mb-2">
            <label for="password" class="block text-[11px] uppercase tracking-[0.18em] text-graphite">
                Password *
            </label>
            <a href="{{ route('admin.forgot-password') }}" class="text-[11px] uppercase tracking-[0.16em] text-bronze hover:text-ink transition-colors">
                Forgot Password?
            </a>
        </div>
        <div class="relative">
            <input
                type="password"
                id="password"
                name="password"
                required
                autocomplete="current-password"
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

    <div class="pt-2">
        <button
            type="submit"
            class="w-full inline-flex items-center justify-center gap-3 px-8 py-4 rounded-full bg-ink hover:bg-bronze text-white text-xs uppercase tracking-[0.2em] font-medium transition-all duration-300"
        >
            <span>Sign In</span>
            <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </button>
    </div>
</form>
@endsection
