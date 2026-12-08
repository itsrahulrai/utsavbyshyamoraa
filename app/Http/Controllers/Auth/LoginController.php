<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class LoginController extends Controller
{
    public function __construct(private CartService $cartService) {}

    public function showForm()
    {
        return view('auth.login');
    }

    // public function login(Request $request) {
    //     $request->validate([
    //         'email'    => 'required|email',
    //         'password' => 'required',
    //     ]);

    //     $key = 'login.' . $request->ip();
    //     if (RateLimiter::tooManyAttempts($key, 5)) {
    //         return back()->withErrors(['email' => 'Too many login attempts. Try again in ' . RateLimiter::availableIn($key) . ' seconds.']);
    //     }

    //     if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
    //         if (!Auth::user()->is_active) {
    //             Auth::logout();
    //             return back()->withErrors(['email' => 'Your account has been disabled.']);
    //         }
    //         RateLimiter::clear($key);

    //         // Capture the guest session id BEFORE regenerating it, so the cart merge
    //         // looks up the correct (pre-login) session — otherwise the guest cart
    //         // items become orphaned and appear to "disappear" after login.
    //         $oldSessionId      = $request->session()->getId();
    //         $hadGuestCartItems = $this->cartService->hasGuestItems($oldSessionId);

    //         $request->session()->regenerate();
    //         $this->cartService->mergeTo(Auth::id(), $oldSessionId);

    //         $fallback = $hadGuestCartItems ? route('cart.index') : route('home');
    //         return redirect()->intended($fallback);
    //     }

    //     RateLimiter::hit($key);
    //     return back()->withErrors(['email' => 'Invalid credentials.'])->withInput($request->only('email'));
    // }


    public function login(Request $request)
    {
        $phone = trim((string) $request->input('phone'));
        $request->merge([
            'phone' => $phone,
        ]);

        $request->validate([
            'phone'    => 'required|string|max:15',
            'password' => 'required',
        ]);

        $key = 'login.' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors(['phone' => 'Too many login attempts. Try again in ' . RateLimiter::availableIn($key) . ' seconds.']);
        }

        // Capture guest session BEFORE Auth::attempt()
        $oldSessionId = $request->session()->getId();

        if (Auth::attempt(['phone' => $phone, 'password' => $request->input('password')], $request->boolean('remember'))) {

            if (!Auth::user()->is_active) {
                Auth::logout();
                return back()->withErrors(['phone' => 'Your account has been disabled.']);
            }

            RateLimiter::clear($key);

            $hadGuestCartItems = $this->cartService->hasGuestItems($oldSessionId);

            $request->session()->regenerate();

            $this->cartService->mergeTo(Auth::id(), $oldSessionId);

            $fallback = $hadGuestCartItems ? route('cart.index') : route('home');

            return redirect()->intended($fallback);
        }

        RateLimiter::hit($key);
        return back()->withErrors(['phone' => 'Invalid phone number or password.'])->withInput($request->only('phone'));
    }


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    // OTP Login
    public function showOtpForm()
    {
        return view('auth.otp');
    }

    public function sendOtp(Request $request)
    {
        $request->validate(['phone' => 'required|string|max:15']);
        $user = User::where('phone', $request->phone)->first();
        if (!$user) {
            return back()->withErrors(['phone' => 'Phone number not registered.']);
        }

        $otp = str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        $user->update(['otp' => $otp, 'otp_expires_at' => now()->addMinutes(10)]);

        // TODO: Integrate SMS gateway (Twilio / MSG91)
        logger('OTP for ' . $user->phone . ': ' . $otp);

        return redirect()->route('login.otp.verify', ['phone' => $request->phone]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate(['phone' => 'required', 'otp' => 'required|string|size:6']);
        $user = User::where('phone', $request->phone)->first();

        if (!$user || !$user->isOtpValid() || $user->otp !== $request->otp) {
            return back()->withErrors(['otp' => 'Invalid or expired OTP.']);
        }

        $user->update(['otp' => null, 'otp_expires_at' => null, 'phone_verified_at' => now()]);

        $oldSessionId      = $request->session()->getId();
        $hadGuestCartItems = $this->cartService->hasGuestItems($oldSessionId);

        Auth::login($user);
        $request->session()->regenerate();
        $this->cartService->mergeTo($user->id, $oldSessionId);

        return redirect($hadGuestCartItems ? route('cart.index') : route('home'));
    }
}
