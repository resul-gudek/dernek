<?php

namespace App\Http\Controllers\Member;

use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Services\PaytrService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $member = $request->user('member');

        return view('member.dashboard', [
            'member' => $member,
            'balance' => $member->outstandingBalance(),
            'unpaidCount' => $member->unpaidDues()->count(),
            'lastPayment' => $member->payments()->where('status', PaymentStatus::Success)->latest('paid_at')->first(),
        ]);
    }

    public function dues(Request $request, PaytrService $paytr): View
    {
        $member = $request->user('member');

        return view('member.dues', [
            'unpaid' => $member->unpaidDues()->get(),
            'paid' => $member->dues()->where('status', 'paid')->latest('paid_at')->take(20)->get(),
            'payments' => $member->payments()->with('dues')->latest()->take(20)->get(),
            'onlinePayment' => $paytr->isAvailable(),
        ]);
    }

    public function profile(Request $request): View
    {
        return view('member.profile', ['member' => $request->user('member')]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $member = $request->user('member');

        $data = $request->validate([
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:150', Rule::unique('members')->ignore($member->id)],
            'occupation' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:50'],
            'district' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $member->update($data + [
            'sms_opt_in' => $request->boolean('sms_opt_in'),
            'email_opt_in' => $request->boolean('email_opt_in'),
        ]);

        return back()->with('success', 'Bilgileriniz güncellendi.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password:member'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $request->user('member')->update(['password' => $request->input('password')]);

        return back()->with('success', 'Şifreniz değiştirildi.');
    }
}
