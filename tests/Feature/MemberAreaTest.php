<?php

namespace Tests\Feature;

use App\Enums\MemberStatus;
use App\Models\Due;
use App\Models\Member;
use App\Notifications\MemberResetPassword;
use App\Services\MemberInvitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class MemberAreaTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_can_login_with_email_or_phone(): void
    {
        $member = Member::factory()->create(['email' => 'uye@example.com', 'phone' => '5321112233', 'password' => 'secret123']);

        $this->post(route('member.login'), ['login' => 'uye@example.com', 'password' => 'secret123'])
            ->assertRedirect(route('member.dashboard'));
        $this->assertAuthenticatedAs($member, 'member');

        $this->post(route('member.logout'));
        $this->post(route('member.login'), ['login' => '0532 111 22 33', 'password' => 'secret123'])
            ->assertRedirect(route('member.dashboard'));
    }

    public function test_candidate_or_left_member_cannot_login(): void
    {
        Member::factory()->create(['email' => 'aday@example.com', 'password' => 'secret123', 'status' => MemberStatus::Candidate]);

        $this->post(route('member.login'), ['login' => 'aday@example.com', 'password' => 'secret123'])
            ->assertSessionHasErrors('login');
        $this->assertGuest('member');
    }

    public function test_member_pages_require_login_and_render(): void
    {
        $this->get(route('member.dues'))->assertRedirect(route('member.login'));

        $member = Member::factory()->create();
        Due::factory()->for($member)->create(['description' => '2026 Yıllık Aidat']);

        $this->actingAs($member, 'member');
        $this->get(route('member.dashboard'))->assertOk();
        $this->get(route('member.dues'))->assertOk()->assertSee('2026 Yıllık Aidat');
        $this->get(route('member.profile'))->assertOk();
    }

    public function test_invitation_lets_member_set_password(): void
    {
        Notification::fake();
        $member = Member::factory()->create(['password' => null]);

        app(MemberInvitation::class)->send($member);

        $token = null;
        Notification::assertSentTo($member, MemberResetPassword::class, function ($n) use (&$token) {
            $token = $n->token;

            return $n->invite;
        });

        $this->post(route('member.password.update'), [
            'token' => $token, 'email' => $member->email, 'password' => 'yenisifre1', 'password_confirmation' => 'yenisifre1',
        ])->assertRedirect(route('member.dashboard'));

        $this->assertAuthenticatedAs($member, 'member');
        $this->assertTrue(Password::broker('members')->getUser(['email' => $member->email])->canLogin());
    }
}
