<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function __construct(private CartService $cartService) {}

    public function showForm() {
        return view('auth.register');
    }

    public function register(Request $request) {
        $request->merge([
            'phone' => trim((string) $request->input('phone')),
        ]);

        $data = $request->validate([
            'phone'    => 'required|string|min:10|max:15|unique:users,phone',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::create($data);
        event(new Registered($user));

        $oldSessionId      = $request->session()->getId();
        $hadGuestCartItems = $this->cartService->hasGuestItems($oldSessionId);

        Auth::login($user);
        $request->session()->regenerate();
        $this->cartService->mergeTo($user->id, $oldSessionId);

        return redirect($hadGuestCartItems ? route('cart.index') : route('home'))
            ->with('success', 'Welcome to Utsavbyshyamoraa');
    }
}
