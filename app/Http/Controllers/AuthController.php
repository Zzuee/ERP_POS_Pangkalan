<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (\App\Models\User::count() === 0) {
            \Illuminate\Support\Facades\Artisan::call('db:seed', ['--force' => true]);
        }

        if (Auth::check()) {
            return redirect()->route(Auth::user()->homeRouteName());
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'identity' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $identity = trim($credentials['identity']);
        $isEmail = filter_var($identity, FILTER_VALIDATE_EMAIL) !== false;
        $fieldType = $isEmail ? 'email' : 'username';
        $normalizedIdentity = $isEmail ? strtolower($identity) : strtolower($identity);

        if (Auth::attempt([$fieldType => $normalizedIdentity, 'password' => $credentials['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->route(Auth::user()->homeRouteName())
                ->with('success', 'Selamat datang kembali, ' . Auth::user()->name . ' (' . strtoupper(Auth::user()->role) . ').');
        }

        return back()->withErrors([
            'identity' => 'Username/Email atau kata sandi tidak sesuai.',
        ])->onlyInput('identity');
    }

    public function profile(): View
    {
        return view('profile.index', [
            'user' => Auth::user(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:25'],
            'address' => ['nullable', 'string', 'max:500'],
            'pangkalan_name' => [$user->isMitra() ? 'nullable' : 'required', 'string', 'max:120'],
            'new_password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $user->name = $validated['name'];
        $user->phone = $validated['phone'] ?? $user->phone;
        if ($user->isPemilik() && ! empty($validated['pangkalan_name'])) {
            $user->pangkalan_name = $validated['pangkalan_name'];
        }

        if (! empty($validated['new_password'])) {
            $user->password = Hash::make($validated['new_password']);
        }

        $user->save();

        if ($user->isMitra() && $user->customer) {
            $user->customer->update([
                'name' => $user->name,
                'phone' => $user->phone,
                'address' => $validated['address'] ?? $user->customer->address,
            ]);
        }

        return back()->with('success', 'Profil pengguna berhasil diperbarui.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari sesi Merchant Apps Pertamina (MAP).');
    }
}
