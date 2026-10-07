<?php

namespace App\Services;

use App\Enums\Role;
use App\Enums\TransactionType;
use App\Mail\MeetingReminderMail;
use App\Models\FixedExpense;
use App\Models\FixedExpenseEntry;
use App\Models\Transaction;
use App\Models\User;
use Carbon\CarbonInterface;
use Filament\Notifications\Notification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use InvalidArgumentException;
use Throwable;

class FixedExpenseService
{
    /** Aktif tüm sabit giderler için verilen ayın ödeme kaydını (yoksa) açar. */
    public function generateForMonth(?CarbonInterface $month = null): int
    {
        $period = ($month ?? now())->copy()->startOfMonth();
        $created = 0;

        foreach (FixedExpense::where('is_active', true)->get() as $expense) {
            $entry = FixedExpenseEntry::firstOrCreate(
                ['fixed_expense_id' => $expense->id, 'period' => $period],
                [
                    'due_date' => $period->copy()->day(min($expense->due_day, $period->daysInMonth)),
                    'amount' => $expense->expected_amount,
                ],
            );

            $created += (int) $entry->wasRecentlyCreated;
        }

        return $created;
    }

    /** Ödemeyi işaretler ve gider tablosuna yazar. */
    public function pay(FixedExpenseEntry $entry, float $amount, CarbonInterface $paidAt, ?int $userId = null): FixedExpenseEntry
    {
        if ($entry->isPaid()) {
            throw new InvalidArgumentException('Bu gider zaten ödenmiş.');
        }

        return DB::transaction(function () use ($entry, $amount, $paidAt, $userId) {
            $expense = $entry->expense;

            $transaction = Transaction::create([
                'type' => TransactionType::Expense,
                'transaction_category_id' => $expense->transaction_category_id,
                'date' => $paidAt,
                'amount' => $amount,
                'description' => 'Sabit gider — '.$entry->title(),
                'received_by' => $expense->payee,
                'created_by' => $userId,
            ]);

            $entry->update(['amount' => $amount, 'paid_at' => $paidAt, 'transaction_id' => $transaction->id]);

            return $entry;
        });
    }

    /** Ödemeyi geri alır; oluşan gider kaydı da silinir. */
    public function undo(FixedExpenseEntry $entry): void
    {
        DB::transaction(function () use ($entry) {
            $entry->transaction?->delete();
            $entry->update(['paid_at' => null, 'transaction_id' => null]);
        });
    }

    /**
     * Vadesine "hatırlatma gün sayısı" kalan veya vadesi geçen ödenmemiş giderler için
     * yönetici/muhasebe kullanıcılarına panel bildirimi ve e-posta gönderir.
     * Vadesi geçenler günde bir kez tekrar hatırlatılır.
     *
     * @return int Hatırlatılan gider sayısı
     */
    public function sendReminders(): int
    {
        $entries = FixedExpenseEntry::unpaid()
            ->with('expense')
            ->whereHas('expense', fn ($q) => $q->where('is_active', true))
            ->get()
            ->filter(fn (FixedExpenseEntry $e) => $e->due_date->lte(today()->addDays($e->expense->remind_days_before))
                && ($e->reminder_sent_at === null || ($e->isOverdue() && $e->reminder_sent_at->lt(today()))));

        if ($entries->isEmpty()) {
            return 0;
        }

        $recipients = User::whereHas('roles', fn ($q) => $q->whereIn('name', [Role::SuperAdmin->value, Role::Manager->value, Role::Accountant->value]))->get();

        foreach ($entries as $entry) {
            $this->notify($recipients, $entry);
            $entry->update(['reminder_sent_at' => now()]);
        }

        return $entries->count();
    }

    /** @param Collection<int, User> $recipients */
    private function notify(Collection $recipients, FixedExpenseEntry $entry): void
    {
        $days = (int) today()->diffInDays($entry->due_date, false);
        $when = match (true) {
            $days < 0 => abs($days).' gün gecikti',
            $days === 0 => 'bugün son gün',
            default => "{$days} gün kaldı",
        };
        $amount = $entry->expectedAmount();
        $body = $entry->due_date->format('d.m.Y').' — '.$when
            .($amount ? ' — '.number_format((float) $amount, 2, ',', '.').' ₺' : '');

        Notification::make()
            ->title('Sabit gider: '.$entry->title())
            ->body($body)
            ->color($days < 0 ? 'danger' : 'warning')
            ->icon('heroicon-o-bell-alert')
            ->sendToDatabase($recipients);

        foreach ($recipients->filter(fn (User $u) => $u->email) as $user) {
            try {
                Mail::to($user->email)->send(new MeetingReminderMail('Sabit gider hatırlatması: '.$entry->title(), $body));
            } catch (Throwable $e) {
                report($e);
            }
        }
    }
}
