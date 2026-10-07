<?php

namespace Tests\Feature;

use App\Models\Member;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MemberTest extends TestCase
{
    use RefreshDatabase;

    public function test_national_id_is_encrypted_and_searchable_by_hash(): void
    {
        $member = Member::factory()->create(['national_id' => '10000000146']);

        $raw = DB::table('members')->where('id', $member->id)->value('national_id');
        $this->assertNotSame('10000000146', $raw);
        $this->assertSame('10000000146', $member->fresh()->national_id);
        $this->assertTrue(Member::whereNationalId('10000000146')->first()->is($member));
        $this->assertSame('100*****146', $member->masked_national_id);
    }

    public function test_member_no_is_generated_and_phone_normalized(): void
    {
        $member = Member::factory()->create(['member_no' => null, 'phone' => '+90 (532) 111 22 33']);

        $this->assertNotEmpty($member->member_no);
        $this->assertSame('5321112233', $member->phone);
    }
}
