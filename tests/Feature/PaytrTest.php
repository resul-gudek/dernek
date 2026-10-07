<?php

namespace Tests\Feature;

use App\Enums\DueStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Due;
use App\Models\Member;
use App\Models\Payment;
use App\Services\DuesService;
use App\Settings\PaytrSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PaytrTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $settings = app(PaytrSettings::class);
        $settings->enabled = true;
        $settings->merchant_id = '123456';
        $settings->merchant_key = 'test-key';
        $settings->merchant_salt = 'test-salt';
        $settings->save();
    }

    private function member(): Member
    {
        return Member::factory()->create(['password' => 'password']);
    }

    private function pendingPayment(Member $member, float $amount = 300): Payment
    {
        $due = Due::factory()->for($member)->create(['amount' => $amount]);
        $payment = app(DuesService::class)->createPendingPayment($member, collect([$due]), PaymentMethod::PayTR, '1.2.3.4');
        $payment->update(['merchant_oid' => 'AID'.$payment->id.'TEST']);

        return $payment;
    }

    private function notification(Payment $payment, string $status = 'success', ?int $amountKurus = null, ?string $hash = null): array
    {
        $total = (string) ($amountKurus ?? (int) round($payment->amount * 100));
        $hash ??= base64_encode(hash_hmac('sha256', $payment->merchant_oid.'test-salt'.$status.$total, 'test-key', true));

        return [
            'merchant_oid' => $payment->merchant_oid,
            'status' => $status,
            'total_amount' => $total,
            'payment_amount' => $total,
            'hash' => $hash,
        ];
    }

    public function test_valid_success_callback_marks_dues_paid_and_is_idempotent(): void
    {
        $payment = $this->pendingPayment($this->member());

        $this->post('/paytr/callback', $this->notification($payment))->assertOk()->assertSee('OK');
        $this->post('/paytr/callback', $this->notification($payment))->assertOk();

        $this->assertSame(PaymentStatus::Success, $payment->fresh()->status);
        $this->assertSame(DueStatus::Paid, $payment->dues()->first()->status);
    }

    public function test_invalid_hash_is_rejected(): void
    {
        $payment = $this->pendingPayment($this->member());

        $this->post('/paytr/callback', $this->notification($payment, hash: 'forged'))->assertStatus(400);

        $this->assertSame(PaymentStatus::Pending, $payment->fresh()->status);
    }

    public function test_failed_callback_and_amount_mismatch_do_not_pay_dues(): void
    {
        $failed = $this->pendingPayment($this->member());
        $this->post('/paytr/callback', $this->notification($failed, 'failed'))->assertOk();
        $this->assertSame(PaymentStatus::Failed, $failed->fresh()->status);

        $tampered = $this->pendingPayment($this->member());
        $this->post('/paytr/callback', $this->notification($tampered, amountKurus: 100))->assertOk();
        $this->assertSame(PaymentStatus::Failed, $tampered->fresh()->status);
        $this->assertSame(DueStatus::Pending, $tampered->dues()->first()->status);
    }

    public function test_member_cannot_pay_or_view_another_members_dues(): void
    {
        $me = $this->member();
        $other = $this->member();
        $othersDue = Due::factory()->for($other)->create();

        $this->actingAs($me, 'member')
            ->post(route('member.payment.start'), ['dues' => [$othersDue->id]])
            ->assertSessionHasErrors('dues');
        $this->assertSame(0, Payment::count());

        $othersPayment = $this->pendingPayment($other);
        $this->actingAs($me, 'member')->get(route('member.payment.show', $othersPayment))->assertNotFound();
    }

    public function test_member_payment_flow_requests_iframe_token(): void
    {
        Http::fake(['www.paytr.com/*' => Http::response(['status' => 'success', 'token' => 'TOKEN123'])]);

        $member = $this->member();
        $due = Due::factory()->for($member)->create(['amount' => 450]);

        $response = $this->actingAs($member, 'member')->post(route('member.payment.start'), ['dues' => [$due->id]]);
        $payment = Payment::sole();
        $response->assertRedirect(route('member.payment.show', $payment));

        $this->actingAs($member, 'member')->get(route('member.payment.show', $payment))
            ->assertOk()
            ->assertSee('https://www.paytr.com/odeme/guvenli/TOKEN123');

        Http::assertSent(fn ($request) => $request['payment_amount'] === '45000'
            && $request['merchant_oid'] === $payment->fresh()->merchant_oid
            && filled($request['paytr_token']));
    }
}
