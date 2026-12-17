@extends('admin.auth.layouts.app')

@section('title', 'OTP Verification — LUMEN ATELIER')

@section('content')
<div class="space-y-2 pb-6 mb-8 border-b border-sand">
    <span class="text-[10px] uppercase tracking-[0.24em] text-bronze font-semibold block">
        Step 02 / Verification
    </span>
    <h2 class="font-serif text-3xl sm:text-4xl font-light text-ink">
        Verify <span class="italic font-normal text-bronze">Security Code</span>
    </h2>
    <p class="text-xs text-graphite font-light leading-relaxed">
        Enter the 6-digit OTP sent to <strong class="text-ink font-medium">{{ session('email') }}</strong>.
    </p>
</div>

<form action="{{ route('admin.otp-verification.post') }}" method="POST" class="space-y-7">
    @csrf

    <div>
        <label for="otp" class="block text-[11px] uppercase tracking-[0.18em] text-graphite mb-2">
            6-Digit OTP Code *
        </label>
        <input
            type="text"
            id="otp"
            name="otp"
            inputmode="numeric"
            maxlength="6"
            pattern="[0-9]{6}"
            required
            autofocus
            autocomplete="one-time-code"
            placeholder="000000"
            class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-3 font-serif text-3xl tracking-[0.4em] text-center text-ink placeholder-graphite/30 transition-colors outline-none"
        />
    </div>

    <div class="space-y-4 pt-2">
        <button
            type="submit"
            class="w-full inline-flex items-center justify-center gap-3 px-8 py-4 rounded-full bg-ink hover:bg-bronze text-white text-xs uppercase tracking-[0.2em] font-medium transition-all duration-300"
        >
            <span>Verify Code</span>
            <i data-lucide="shield-check" class="w-4 h-4"></i>
        </button>

        <div class="flex items-center justify-between text-[11px] uppercase tracking-[0.16em] text-graphite">
            <a href="{{ route('admin.forgot-password') }}" class="hover:text-ink transition-colors">
                Resend / Change Email
            </a>
            <a href="{{ route('admin.login') }}" class="hover:text-ink transition-colors">
                Back to Sign In
            </a>
        </div>
    </div>
</form>
@endsection
