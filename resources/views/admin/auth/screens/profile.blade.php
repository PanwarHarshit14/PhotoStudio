@extends('admin.layouts.app')

@section('title', 'Profile & Security — LUMEN ATELIER Admin')
@section('page-kicker', 'Account Settings')
@section('page-title', 'Profile & Security')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    <!-- Left Column: Account Details -->
    <div class="lg:col-span-7 bg-gallery rounded-2xl border border-sand p-7 sm:p-10 shadow-editorial">
        <div class="pb-5 mb-7 border-b border-sand">
            <span class="text-[10px] uppercase tracking-[0.22em] text-bronze font-semibold block">Identity</span>
            <h2 class="font-serif text-3xl font-light text-ink mt-1">Administrator Profile</h2>
            <p class="text-xs text-graphite mt-1">
                Changing your email address will sign you out so you can re-authenticate with the updated credentials.
            </p>
        </div>

        <form action="{{ route('admin.profile.post') }}" method="POST" class="space-y-7">
            @csrf

            <div>
                <label for="name" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                    Full Name *
                </label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $admin->name) }}"
                    required
                    class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2.5 text-sm text-ink transition-colors outline-none"
                />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-7">
                <div>
                    <label for="username" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                        Username *
                    </label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username', $admin->username) }}"
                        required
                        class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2.5 text-sm text-ink transition-colors outline-none"
                    />
                </div>

                <div>
                    <label for="email" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                        Email Address *
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $admin->email) }}"
                        required
                        class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2.5 text-sm text-ink transition-colors outline-none"
                    />
                </div>
            </div>

            <div class="pt-2 flex justify-end">
                <button
                    type="submit"
                    class="inline-flex items-center gap-2.5 px-8 py-3.5 rounded-full bg-ink hover:bg-bronze text-white text-xs uppercase tracking-[0.2em] font-medium transition-colors"
                >
                    <span>Save Profile</span>
                    <i data-lucide="check" class="w-4 h-4"></i>
                </button>
            </div>
        </form>
    </div>

    <!-- Right Column: Change Password -->
    <div class="lg:col-span-5 bg-gallery rounded-2xl border border-sand p-7 sm:p-10 shadow-editorial">
        <div class="pb-5 mb-7 border-b border-sand">
            <span class="text-[10px] uppercase tracking-[0.22em] text-bronze font-semibold block">Security</span>
            <h2 class="font-serif text-3xl font-light text-ink mt-1">Change Password</h2>
            <p class="text-xs text-graphite mt-1">
                Use at least 6 characters for your administrator password.
            </p>
        </div>

        <form action="{{ route('admin.profile.post') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="current_password" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                    Current Password *
                </label>
                <div class="relative">
                    <input
                        type="password"
                        id="current_password"
                        name="current_password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                        class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink pl-0 pr-9 py-2.5 text-sm text-ink placeholder-graphite/40 transition-colors outline-none"
                    />
                    <button
                        type="button"
                        data-toggle-password="current_password"
                        aria-label="Toggle current password visibility"
                        class="absolute right-0 top-1/2 -translate-y-1/2 p-1.5 text-graphite hover:text-ink transition-colors"
                    >
                        <i data-lucide="eye" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>

            <div>
                <label for="new_password" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                    New Password *
                </label>
                <div class="relative">
                    <input
                        type="password"
                        id="new_password"
                        name="password"
                        required
                        minlength="6"
                        autocomplete="new-password"
                        placeholder="••••••••"
                        class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink pl-0 pr-9 py-2.5 text-sm text-ink placeholder-graphite/40 transition-colors outline-none"
                    />
                    <button
                        type="button"
                        data-toggle-password="new_password"
                        aria-label="Toggle new password visibility"
                        class="absolute right-0 top-1/2 -translate-y-1/2 p-1.5 text-graphite hover:text-ink transition-colors"
                    >
                        <i data-lucide="eye" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>

            <div>
                <label for="new_password_confirmation" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
                    Confirm New Password *
                </label>
                <div class="relative">
                    <input
                        type="password"
                        id="new_password_confirmation"
                        name="password_confirmation"
                        required
                        minlength="6"
                        autocomplete="new-password"
                        placeholder="••••••••"
                        class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink pl-0 pr-9 py-2.5 text-sm text-ink placeholder-graphite/40 transition-colors outline-none"
                    />
                    <button
                        type="button"
                        data-toggle-password="new_password_confirmation"
                        aria-label="Toggle password confirmation visibility"
                        class="absolute right-0 top-1/2 -translate-y-1/2 p-1.5 text-graphite hover:text-ink transition-colors"
                    >
                        <i data-lucide="eye" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>

            <div class="pt-2">
                <button
                    type="submit"
                    class="w-full inline-flex items-center justify-center gap-2.5 px-8 py-3.5 rounded-full bg-stone border border-sand hover:border-ink text-ink text-xs uppercase tracking-[0.2em] font-medium transition-colors"
                >
                    <span>Update Password</span>
                    <i data-lucide="lock" class="w-4 h-4"></i>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
