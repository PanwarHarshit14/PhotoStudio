@extends('admin.auth.layouts.app')

@section('title', 'Forgot Password — LUMEN ATELIER')

@section('content')
<div class="space-y-2 pb-6 mb-8 border-b border-sand">
    <span class="text-[10px] uppercase tracking-[0.24em] text-bronze font-semibold block">
        Password Recovery
    </span>
    <h2 class="font-serif text-3xl sm:text-4xl font-light text-ink">
        Request <span class="italic font-normal text-bronze">Verification OTP</span>
    </h2>
    <p class="text-xs text-graphite font-light leading-relaxed">
        Enter the email address linked to your administrator account. A 6-digit verification code will be sent and remains valid for 5 minutes.
    </p>
</div>

<form action="{{ route('admin.forgot-password.post') }}" method="POST" class="space-y-7">
    @csrf

    <div>
        <label for="email" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
            Admin Email Address *
        </label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            required
            autofocus
            autocomplete="email"
            placeholder="admin@lumenatelier.studio"
            class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2.5 text-sm text-ink placeholder-graphite/40 transition-colors outline-none"
        />
    </div>

    <div class="space-y-4 pt-2">
        <button
            type="submit"
            class="w-full inline-flex items-center justify-center gap-3 px-8 py-4 rounded-full bg-ink hover:bg-bronze text-white text-xs uppercase tracking-[0.2em] font-medium transition-all duration-300"
        >
            <span>Send Verification Code</span>
            <i data-lucide="mail" class="w-4 h-4"></i>
        </button>

        <div class="text-center">
            <a href="{{ route('admin.login') }}" class="inline-flex items-center gap-1.5 text-[11px] uppercase tracking-[0.18em] text-graphite hover:text-ink transition-colors">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Return to Sign In</span>
            </a>
        </div>
    </div>
</form>
@endsection
