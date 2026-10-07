<?php

namespace Tests\Feature;

use App\Enums\DueStatus;
use App\Enums\PaymentMethod;
use App\Enums\TransactionType;
use App\Filament\Resources\Debts\Pages\ListDebts;
use App\Filament\Resources\Members\MemberActions;
use App\Filament\Resources\Members\Pages\EditMember;
use App\Filament\Resources\Members\RelationManagers\DuesRelationManager;
use App\Filament\Resources\Transactions\Pages\ManageTransactions;
use App\Models\Debt;
use App\Models\Due;
use App\Models\Member;
use App\Models\Transaction;
use App\Models\TransactionCategory;
use App\Services\DebtService;
use App\Services\DuesService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Livewire\Livewire;
use Tests\TestCase;

class FinanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_plan_creates_monthly_dues_and_skips_existing_months(): void
    {
        $member = Member::factory()->create(['monthly_dues_amount' => 100]);
        $service = app(DuesService::class);
        $start = Carbon::parse('2030-01-31');

        $this->assertSame(6, $service->generatePlan($member, 6, $start));
        $this->assertSame(6, $member->dues()->count());
        $this->assertSame(12, $service->generatePlan($member, 12, $start) + 6);
        $this->assertSame(12, $member->dues()->count());
        $this->assertEquals(100, $member->dues()->first()->amount);
        $this->assertSame('2030-02-28', $member->dues()->orderBy('due_date')->skip(1)->first()->due_date->toDateString());
    }

    public function test_period_generation_skips_members_without_dues_tracking(): void
    {
        Member::factory()->create();
        Member::factory()->create(['dues_tracking' => false]);
        $period = \App\Models\DuesPeriod::create(['name' => 'X', 'year' => 2030, 'amount' => 10, 'due_date' => '2030-01-01']);

        $this->assertSame(1, app(DuesService::class)->generateForPeriod($period));
    }

    public function test_dues_payment_creates_income_entry_once(): void
    {
        $member = Member::factory()->create();
        $due = Due::factory()->for($member)->create(['amount' => 200]);

        $payment = app(DuesService::class)->recordManualPayment($member, collect([$due]), PaymentMethod::Cash, paidAt: Carbon::parse('2030-03-05'));
        app(DuesService::class)->completePayment($payment);

        $this->assertSame(1, Transaction::count());
        $t = Transaction::first();
        $this->assertSame(TransactionType::Income, $t->type);
        $this->assertSame(TransactionCategory::DUES, $t->category->name);
        $this->assertEquals(200, $t->amount);
        $this->assertTrue($t->isAutomatic());
        $this->assertSame('2030-03-05', $t->date->toDateString());
    }

    public function test_debt_payment_creates_expense_and_cannot_exceed_remaining(): void
    {
        $debt = Debt::create(['creditor' => 'Ev sahibi', 'amount' => 1000]);
        $service = app(DebtService::class);

        $payment = $service->pay($debt, 400, now());
        $this->assertEquals(600, $debt->fresh()->remaining);
        $this->assertSame(TransactionType::Expense, $payment->transaction->type);
        $this->assertSame(1, Debt::open()->count());

        $this->expectException(\InvalidArgumentException::class);
        $service->pay($debt->fresh(), 700, now());
    }

    public function test_debt_fully_paid_is_closed_and_deleting_payment_removes_expense(): void
    {
        $debt = Debt::create(['creditor' => 'Tedarikçi', 'amount' => 300]);
        $payment = app(DebtService::class)->pay($debt, 300, now());

        $this->assertTrue($debt->fresh()->isPaidOff());
        $this->assertSame(0, Debt::open()->count());

        $payment->delete();
        $this->assertSame(0, Transaction::count());
    }

    public function test_manual_transaction_records_user_and_category_type(): void
    {
        $user = $this->adminUser();
        $this->actingAs($user);
        $rent = TransactionCategory::where('name', 'Kira')->firstOrFail();

        Livewire::test(ManageTransactions::class)
            ->callAction('create', [
                'type' => 'expense',
                'transaction_category_id' => $rent->id,
                'date' => '2030-04-01',
                'amount' => 5000,
                'handed_by' => 'Başkan',
                'received_by' => 'Ev sahibi',
                'description' => 'Nisan kirası',
            ])
            ->assertHasNoActionErrors();

        $t = Transaction::firstOrFail();
        $this->assertSame($user->id, $t->created_by);
        $this->assertSame(TransactionType::Expense, $t->type);
    }

    public function test_member_edit_page_plan_action_and_pay_action(): void
    {
        $this->actingAs($this->adminUser());
        $member = Member::factory()->create(['monthly_dues_amount' => 120]);

        Livewire::test(EditMember::class, ['record' => $member->id])
            ->callAction('duesPlan', ['months' => 6, 'amount' => 120, 'start' => now()->addMonth()->toDateString()])
            ->assertHasNoActionErrors();

        $this->assertSame(6, $member->dues()->count());

        $due = $member->dues()->orderBy('due_date')->first();
        Livewire::test(DuesRelationManager::class, ['ownerRecord' => $member, 'pageClass' => EditMember::class])
            ->callTableAction('payDue', $due, ['paid_at' => today()->toDateString(), 'method' => 'cash'])
            ->assertHasNoTableActionErrors();

        $this->assertSame(DueStatus::Paid, $due->fresh()->status);
        $this->assertSame(1, Transaction::where('type', 'income')->count());
    }

    public function test_debt_list_loads(): void
    {
        $this->actingAs($this->adminUser());
        Debt::create(['creditor' => 'A', 'amount' => 50]);

        Livewire::test(ListDebts::class)->assertSuccessful();
    }

    public function test_finance_pages_render(): void
    {
        $this->actingAs($this->adminUser());
        $debt = Debt::create(['creditor' => 'A', 'amount' => 50]);
        app(DebtService::class)->pay($debt, 10, now());

        foreach ([
            \App\Filament\Resources\Transactions\TransactionResource::getUrl('index'),
            \App\Filament\Resources\TransactionCategories\TransactionCategoryResource::getUrl('index'),
            \App\Filament\Resources\Debts\DebtResource::getUrl('index'),
            \App\Filament\Resources\Debts\DebtResource::getUrl('create'),
            \App\Filament\Resources\Debts\DebtResource::getUrl('edit', ['record' => $debt]),
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_gram_debt_is_paid_in_grams_and_expense_uses_try_equivalent(): void
    {
        $this->actingAs($this->adminUser());
        $debt = Debt::create(['creditor' => 'Kuyumcu', 'amount' => 20, 'unit' => 'gr']);

        Livewire::test(ListDebts::class)
            ->filterTable('open', null)
            ->callTableAction('pay', $debt, ['amount' => 5.5, 'try_amount' => 22000, 'paid_at' => today()->toDateString()])
            ->assertHasNoTableActionErrors();

        $this->assertEquals(14.5, $debt->fresh()->remaining);
        $t = Transaction::firstOrFail();
        $this->assertEquals(22000, $t->amount);
        $this->assertStringContainsString('5,5 gr', $t->description);

        // TL karşılığı girilmezse gider kaydı oluşmaz
        app(DebtService::class)->pay($debt->fresh(), 1, now());
        $this->assertSame(1, Transaction::count());
        $this->assertEquals(13.5, $debt->fresh()->remaining);
    }

    public function test_try_debt_pay_action_writes_expense(): void
    {
        $this->actingAs($this->adminUser());
        $debt = Debt::create(['creditor' => 'Market', 'amount' => 800]);

        Livewire::test(ListDebts::class)
            ->callTableAction('pay', $debt, ['amount' => 300, 'paid_at' => today()->toDateString()])
            ->assertHasNoTableActionErrors();

        $this->assertEquals(500, $debt->fresh()->remaining);
        $this->assertEquals(300, Transaction::firstOrFail()->amount);
    }
}
