<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(): View
    {
        return view('member.auth.login');
    }

    /** E-posta veya cep telefonu + şifre ile giriş. */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $login = trim($data['login']);
        $member = str_contains($login, '@')
            ? Member::where('email', $login)->first()
            : Member::where('phone', Member::normalizePhone($login))->first();

        if (! $member || ! $member->canLogin() || ! Hash::check($data['password'], $member->password)) {
            throw ValidationException::withMessages(['login' => 'Giriş bilgileri hatalı veya hesabınız aktif değil.']);
        }

        Auth::guard('member')->login($member, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('member.dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('member')->logout();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
