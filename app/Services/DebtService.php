<?php

namespace App\Services;

use App\Enums\DebtUnit;
use App\Enums\TransactionType;
use App\Models\Debt;
use App\Models\DebtPayment;
use App\Models\Transaction;
use App\Models\TransactionCategory;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class DebtService
{
    /**
     * Borca ödeme kaydeder. TL borçlarda tutar, gram borçlarda ise TL karşılığı (verilmişse)
     * gider tablosuna yazılır.
     */
    public function pay(Debt $debt, float $amount, CarbonInterface $paidAt, ?string $notes = null, ?int $userId = null, ?float $tryAmount = null): DebtPayment
    {
        if ($amount <= 0 || $amount > $debt->remaining + 0.0001) {
            throw new InvalidArgumentException('Ödeme tutarı kalan borcu aşamaz.');
        }

        $tryAmount = $debt->unit === DebtUnit::Try ? $amount : $tryAmount;

        return DB::transaction(function () use ($debt, $amount, $paidAt, $notes, $userId, $tryAmount) {
            $payment = $debt->payments()->create([
                'amount' => $amount,
                'try_amount' => $tryAmount,
                'paid_at' => $paidAt,
                'notes' => $notes,
                'created_by' => $userId,
            ]);

            if ($tryAmount > 0) {
                Transaction::create([
                    'type' => TransactionType::Expense,
                    'transaction_category_id' => TransactionCategory::system(TransactionCategory::DEBT_PAYMENT, TransactionType::Expense)->id,
                    'date' => $paidAt,
                    'amount' => $tryAmount,
                    'description' => 'Borç ödemesi — '.$debt->creditor
                        .($debt->unit === DebtUnit::Gram ? ' ('.$debt->format($amount).')' : ''),
                    'received_by' => $debt->creditor,
                    'debt_payment_id' => $payment->id,
                    'created_by' => $userId,
                ]);
            }

            return $payment;
        });
    }
}
