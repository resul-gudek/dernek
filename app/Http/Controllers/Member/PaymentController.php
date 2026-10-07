<?php

namespace App\Http\Controllers\Member;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\DuesService;
use App\Services\PaytrService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class PaymentController extends Controller
{
    /** Seçilen aidatlar için bekleyen ödeme açar ve PayTR sayfasına yönlendirir. */
    public function start(Request $request, DuesService $dues, PaytrService $paytr): RedirectResponse
    {
        abort_unless($paytr->isAvailable(), 404);

        $data = $request->validate([
            'dues' => ['required', 'array', 'min:1'],
            'dues.*' => ['integer'],
        ], ['dues.required' => 'Ödemek istediğiniz aidatları seçin.']);

        $member = $request->user('member');

        // Yalnızca oturumdaki üyenin kendi ödenmemiş aidatları (başka üyenin borcu seçilemez).
        $selected = $member->unpaidDues()->whereIn('id', $data['dues'])->get();

        if ($selected->isEmpty()) {
            return back()->withErrors(['dues' => 'Seçilen aidatlar bulunamadı veya zaten ödenmiş.']);
        }

        $payment = $dues->createPendingPayment($member, $selected, PaymentMethod::PayTR, $request->ip());

        return redirect()->route('member.payment.show', $payment);
    }

    public function show(Request $request, Payment $payment, PaytrService $paytr): View|RedirectResponse
    {
        abort_unless($payment->member_id === $request->user('member')->id, 404);

        if ($payment->status !== PaymentStatus::Pending) {
            return redirect()->route('member.dues');
        }

        try {
            $iframeUrl = $paytr->createIframeUrl($payment);
        } catch (Throwable $e) {
            report($e);

            return redirect()->route('member.dues')->withErrors(['payment' => 'Ödeme sayfası açılamadı. Lütfen daha sonra tekrar deneyin.']);
        }

        return view('member.payment', ['payment' => $payment->load('dues'), 'iframeUrl' => $iframeUrl]);
    }

    public function result(Request $request): View
    {
        return view('member.payment-result', ['success' => $request->query('durum') === 'basarili']);
    }
}
