<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\AdminOtpMail;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    // Login Form
    public function showlogin()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.screens.login');
    }

    // Login Logic
    public function doLogin(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|min:6',
        ]);

        $credentials = $request->only('username', 'password');
        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'));
        }

        return redirect()->back()
            ->withInput($request->only('username'))
            ->withErrors(['username' => 'Invalid credentials']);
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Logged out successfully.');
    }

    // Forgot Password Form
    public function showForgotPasswordForm()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.screens.forgot');
    }

    // Forgot Password Logic
    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:admins,email',
        ]);

        $admin = Admin::where('email', $request->email)->first();
        $otp = random_int(100000, 999999);

        session(['otp' => $otp, 'email' => $request->email]);
        Cache::put('reset_otp_' . $request->email, $otp, now()->addMinutes(5));

        Mail::to($admin->email)->send(new AdminOtpMail((string) $otp, $admin->name));

        return redirect()->route('admin.otp-verification')->with('success', 'OTP sent to your email.');
    }

    // OTP Verification Form
    public function showOtpVerificationForm()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        if (!session('email')) {
            return redirect()->route('admin.forgot-password')
                ->withErrors(['email' => 'Please enter your email address to request an OTP.']);
        }

        return view('admin.auth.screens.otp');
    }

    // OTP Verification Logic
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        $email = session('email');
        if (!$email) {
            return back()->withErrors(['otp' => 'Session expired. Please request a new OTP.']);
        }

        $otp = $request->input('otp');
        if ((string) Cache::get('reset_otp_' . $email) === (string) $otp) {
            session(['verified_email' => $email]);

            return redirect()->route('admin.reset-password');
        }

        return back()->withErrors(['otp' => 'Invalid OTP or OTP expired.']);
    }

    // Reset Password Form
    public function showResetPasswordForm()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        if (!session('verified_email')) {
            return redirect()->route('admin.forgot-password')->withErrors(['error' => 'Unauthorized access!']);
        }

        return view('admin.auth.screens.reset');
    }

    // Reset Password Logic
    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|confirmed|min:6',
        ]);

        $email = session('verified_email');
        if (!$email) {
            return redirect()->route('admin.forgot-password')->withErrors(['error' => 'Unauthorized access!']);
        }

        $admin = Admin::where('email', $email)->firstOrFail();
        $admin->password = Hash::make($request->input('password'));
        $admin->save();

        session()->forget(['otp', 'email', 'verified_email']);
        Cache::forget('reset_otp_' . $email);

        return redirect()->route('admin.login')->with('success', 'Password reset successfully.');
    }

    // Show Change Profile Form
    public function changeProfile()
    {
        $admin = Auth::guard('admin')->user();

        return view('admin.auth.screens.profile', compact('admin'));
    }

    // Save Profile Changes
    public function changeProfileSave(Request $request)
    {
        /** @var \App\Models\Admin $admin */
        $admin = Auth::guard('admin')->user();

        if ($request->filled('password') || $request->filled('current_password')) {
            $request->validate([
                'current_password' => 'required|string',
                'password' => 'required|string|min:6|confirmed',
            ]);

            if (!Hash::check($request->input('current_password'), $admin->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect.']);
            }

            $admin->password = Hash::make($request->input('password'));
            $admin->save();

            return redirect()->route('admin.profile')->with('success', 'Password updated successfully.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:admins,username,' . $admin->id,
            'email' => 'required|email|max:255|unique:admins,email,' . $admin->id,
        ]);

        $emailChanged = $admin->email !== $request->email;

        $admin->name = $request->name;
        $admin->username = $request->username;
        $admin->email = $request->email;
        $admin->save();

        // Log out if email changed to ensure re-authentication
        if ($emailChanged) {
            Auth::guard('admin')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')
                ->with('success', 'Profile updated successfully. Please login with your new credentials.');
        }

        return redirect()->route('admin.profile')->with('success', 'Profile updated successfully.');
    }
}
