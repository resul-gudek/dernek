<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Enums\TransactionType;
use App\Filament\Resources\FixedExpenseEntries\FixedExpenseEntryResource;
use App\Filament\Resources\FixedExpenseEntries\Pages\ListFixedExpenseEntries;
use App\Models\FixedExpense;
use App\Models\FixedExpenseEntry;
use App\Models\Transaction;
use App\Models\TransactionCategory;
use App\Models\User;
use App\Services\FixedExpenseService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class FixedExpenseTest extends TestCase
{
    use RefreshDatabase;

    private function expense(array $attrs = []): FixedExpense
    {
        return FixedExpense::create($attrs + [
            'name' => 'Elektrik',
            'transaction_category_id' => TransactionCategory::system('Elektrik', TransactionType::Expense)->id,
            'expected_amount' => 500,
            'due_day' => 31,
            'remind_days_before' => 3,
        ]);
    }

    private function accountant(): User
    {
        RoleModel::findOrCreate(Role::Accountant->value, 'web');
        $user = User::factory()->create();
        $user->assignRole(Role::Accountant->value);

        return $user;
    }

    public function test_generation_is_idempotent_and_clamps_due_day_to_month_end(): void
    {
        $this->expense();
        $this->expense(['name' => 'Pasif', 'is_active' => false]);
        $service = app(FixedExpenseService::class);

        $this->assertSame(1, $service->generateForMonth(Carbon::parse('2030-02-10')));
        $this->assertSame(0, $service->generateForMonth(Carbon::parse('2030-02-20')));
        $this->assertSame('2030-02-28', FixedExpenseEntry::first()->due_date->toDateString());
        $this->assertEquals(500, FixedExpenseEntry::first()->amount);
    }

    public function test_paying_writes_expense_transaction_and_undo_removes_it(): void
    {
        $this->expense();
        Carbon::setTestNow('2030-03-05');
        $service = app(FixedExpenseService::class);
        $service->generateForMonth();
        $entry = FixedExpenseEntry::first();

        $service->pay($entry, 612.50, today());

        $this->assertTrue($entry->fresh()->isPaid());
        $this->assertSame(1, Transaction::where('type', 'expense')->where('amount', 612.50)->count());

        $service->undo($entry->fresh());

        $this->assertFalse($entry->fresh()->isPaid());
        $this->assertSame(0, Transaction::count());
    }

    public function test_reminders_fire_once_before_due_and_daily_when_overdue(): void
    {
        Mail::fake();
        $user = $this->accountant();
        $this->expense(['due_day' => 10]);
        $service = app(FixedExpenseService::class);

        Carbon::setTestNow('2030-03-01');
        $service->generateForMonth();
        $this->assertSame(0, $service->sendReminders());

        Carbon::setTestNow('2030-03-08');
        $this->assertSame(1, $service->sendReminders());
        $this->assertSame(0, $service->sendReminders());
        $this->assertSame(1, $user->notifications()->count());

        Carbon::setTestNow('2030-03-11');
        $this->assertSame(1, $service->sendReminders());

        $service->pay(FixedExpenseEntry::first(), 500, today());
        Carbon::setTestNow('2030-03-12');
        $this->assertSame(0, $service->sendReminders());
    }

    public function test_tracking_page_pay_action(): void
    {
        $this->expense();
        app(FixedExpenseService::class)->generateForMonth();
        $this->actingAs($this->accountant());

        Livewire::test(ListFixedExpenseEntries::class)
            ->callTableAction('pay', FixedExpenseEntry::first(), ['amount' => 450, 'paid_at' => today()->toDateString()])
            ->assertHasNoTableActionErrors();

        $this->assertTrue(FixedExpenseEntry::first()->isPaid());
        $this->assertTrue(FixedExpenseEntryResource::canViewAny());
    }
}
