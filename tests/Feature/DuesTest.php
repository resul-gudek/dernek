<?php

namespace Tests\Feature;

use App\Enums\DueStatus;
use App\Enums\MemberStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Due;
use App\Models\DuesPeriod;
use App\Models\Member;
use App\Services\DuesService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DuesTest extends TestCase
{
    use RefreshDatabase;

    public function test_generate_for_period_only_targets_active_members_once(): void
    {
        Member::factory()->count(3)->create();
        Member::factory()->create(['status' => MemberStatus::Passive]);
        Member::factory()->create(['status' => MemberStatus::Candidate]);

        $period = DuesPeriod::create(['name' => '2026 Aidat', 'year' => 2026, 'amount' => 500, 'due_date' => now()->addMonth()]);
        $service = app(DuesService::class);

        $this->assertSame(3, $service->generateForPeriod($period));
        $this->assertSame(0, $service->generateForPeriod($period));
        $this->assertSame(3, Due::count());
        $this->assertSame(DueStatus::Pending, Due::first()->status);
    }

    public function test_mark_overdue(): void
    {
        $late = Due::factory()->create(['due_date' => now()->subDay()]);
        $notYet = Due::factory()->create(['due_date' => now()->addDay()]);

        $this->assertSame(1, app(DuesService::class)->markOverdue());
        $this->assertSame(DueStatus::Overdue, $late->fresh()->status);
        $this->assertSame(DueStatus::Pending, $notYet->fresh()->status);
    }

    public function test_manual_payment_marks_dues_paid(): void
    {
        $member = Member::factory()->create();
        $dues = Due::factory()->count(2)->for($member)->create(['amount' => 250]);

        $payment = app(DuesService::class)->recordManualPayment($member, $dues, PaymentMethod::Cash, 'MKB-1');

        $this->assertSame(PaymentStatus::Success, $payment->status);
        $this->assertEquals(500, $payment->amount);
        $this->assertSame(0.0, $member->outstandingBalance());
        $this->assertCount(2, $payment->dues);
    }
}
