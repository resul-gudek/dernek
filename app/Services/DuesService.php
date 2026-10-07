<?php

namespace App\Services;

use App\Enums\DueStatus;
use App\Enums\MemberStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\TransactionType;
use App\Models\Due;
use App\Models\DuesPeriod;
use App\Models\Member;
use App\Models\Payment;
use App\Models\Transaction;
use App\Models\TransactionCategory;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DuesService
{
    /**
     * Dönem için aktif üyelere (veya verilen üyelere) aidat borcu oluşturur. Zaten borcu olanları atlar.
     *
     * @param  iterable<Member>|null  $members
     * @return int oluşturulan kayıt sayısı
     */
    public function generateForPeriod(DuesPeriod $period, ?iterable $members = null): int
    {
        $members ??= Member::where('status', MemberStatus::Active)->where('dues_tracking', true)->cursor();
        $created = 0;

        foreach ($members as $member) {
            $due = Due::firstOrCreate(
                ['member_id' => $member->id, 'dues_period_id' => $period->id],
                [
                    'description' => $period->name,
                    'amount' => $period->amount,
                    'due_date' => $period->due_date,
                    'status' => $period->due_date->isPast() ? DueStatus::Overdue : DueStatus::Pending,
                ],
            );

            if ($due->wasRecentlyCreated) {
                $created++;
            }
        }

        return $created;
    }

    /**
     * Üyenin aylık aidat tutarıyla 6 / 12 (veya istenen) aylık borç planı oluşturur.
     * Aynı ay için zaten (iptal edilmemiş) borcu olan aylar atlanır.
     *
     * @return int oluşturulan aidat sayısı
     */
    public function generatePlan(Member $member, int $months, CarbonInterface $start, ?float $amount = null): int
    {
        $amount ??= (float) $member->monthly_dues_amount;
        $created = 0;

        for ($i = 0; $i < $months; $i++) {
            $dueDate = $start->copy()->addMonthsNoOverflow($i)->startOfDay();

            $exists = $member->dues()
                ->where('status', '!=', DueStatus::Cancelled)
                ->whereYear('due_date', $dueDate->year)
                ->whereMonth('due_date', $dueDate->month)
                ->exists();

            if ($exists) {
                continue;
            }

            $member->dues()->create([
                'description' => $dueDate->translatedFormat('F Y').' Aidatı',
                'amount' => $amount,
                'due_date' => $dueDate,
                'status' => $dueDate->isPast() ? DueStatus::Overdue : DueStatus::Pending,
            ]);
            $created++;
        }

        return $created;
    }

    /** Son ödeme tarihi geçmiş bekleyen aidatları "gecikmiş" yapar. */
    public function markOverdue(): int
    {
        return Due::where('status', DueStatus::Pending)
            ->whereDate('due_date', '<', today())
            ->update(['status' => DueStatus::Overdue]);
    }

    /**
     * Ödenmemiş aidatlar için bekleyen bir ödeme kaydı açar (PayTR akışı).
     *
     * @param  Collection<int, Due>  $dues
     */
    public function createPendingPayment(Member $member, Collection $dues, PaymentMethod $method, ?string $ip = null): Payment
    {
        return DB::transaction(function () use ($member, $dues, $method, $ip) {
            $payment = $member->payments()->create([
                'amount' => $dues->sum('amount'),
                'method' => $method,
                'status' => PaymentStatus::Pending,
                'ip' => $ip,
            ]);

            $payment->dues()->attach($dues->mapWithKeys(fn (Due $due) => [$due->id => ['amount' => $due->amount]]));

            return $payment;
        });
    }

    /**
     * Elden / havale ile alınan ödemeyi kaydeder ve aidatları ödendi yapar.
     *
     * @param  Collection<int, Due>  $dues
     */
    public function recordManualPayment(Member $member, Collection $dues, PaymentMethod $method, ?string $reference = null, ?string $notes = null, ?int $userId = null, ?CarbonInterface $paidAt = null): Payment
    {
        return DB::transaction(function () use ($member, $dues, $method, $reference, $notes, $userId, $paidAt) {
            $payment = $this->createPendingPayment($member, $dues, $method);
            $payment->update(['reference' => $reference, 'notes' => $notes, 'created_by' => $userId]);

            return $this->completePayment($payment, paidAt: $paidAt);
        });
    }

    public function completePayment(Payment $payment, array $payload = [], ?CarbonInterface $paidAt = null): Payment
    {
        return DB::transaction(function () use ($payment, $payload, $paidAt) {
            $paidAt ??= now();

            $payment->update([
                'status' => PaymentStatus::Success,
                'paid_at' => $paidAt,
                'payload' => $payload ?: $payment->payload,
            ]);

            $payment->dues()->update(['status' => DueStatus::Paid, 'paid_at' => $paidAt]);

            $this->recordIncome($payment);

            return $payment;
        });
    }

    public function failPayment(Payment $payment, ?string $reason = null, array $payload = []): Payment
    {
        $payment->update([
            'status' => PaymentStatus::Failed,
            'failure_reason' => $reason ? mb_substr($reason, 0, 250) : null,
            'payload' => $payload ?: $payment->payload,
        ]);

        return $payment;
    }

    /** Başarılı aidat ödemesini gelir tablosuna (tek seferlik) yazar. */
    private function recordIncome(Payment $payment): void
    {
        $payment->loadMissing('member', 'creator');

        Transaction::firstOrCreate(
            ['payment_id' => $payment->id],
            [
                'type' => TransactionType::Income,
                'transaction_category_id' => TransactionCategory::system(TransactionCategory::DUES, TransactionType::Income)->id,
                'date' => $payment->paid_at,
                'amount' => $payment->amount,
                'description' => 'Aidat — '.$payment->member->full_name,
                'handed_by' => $payment->member->full_name,
                'received_by' => $payment->creator?->name,
                'created_by' => $payment->created_by,
            ],
        );
    }
}
