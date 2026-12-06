<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;

class PasswordController extends Controller
{
    public function request(): View
    {
        return view('member.auth.forgot-password');
    }

    public function email(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']]);

        // Hesabın varlığını açığa çıkarmamak için her durumda aynı mesaj.
        Password::broker('members')->sendResetLink($request->only('email'));

        return back()->with('success', 'E-posta adresiniz kayıtlıysa şifre belirleme bağlantısı gönderildi.');
    }

    public function reset(Request $request, string $token): View
    {
        return view('member.auth.reset-password', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ]);

        $status = Password::broker('members')->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (Member $member, string $password) {
                $member->forceFill(['password' => $password])->setRememberToken(null);
                $member->save();

                if ($member->canLogin()) {
                    Auth::guard('member')->login($member);
                }
            },
        );

        if ($status !== Password::PASSWORD_RESET) {
            return back()->withErrors(['email' => 'Bağlantı geçersiz veya süresi dolmuş. Lütfen yeni bağlantı isteyin.']);
        }

        $request->session()->regenerate();

        return redirect()->route('member.dashboard')->with('success', 'Şifreniz kaydedildi.');
    }
}
