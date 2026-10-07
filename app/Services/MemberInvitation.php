<?php

namespace App\Services;

use App\Models\Member;
use App\Notifications\MemberResetPassword;
use Illuminate\Support\Facades\Password;

/**
 * Üyeye, üye paneli şifresini belirlemesi için davet bağlantısı gönderir.
 */
class MemberInvitation
{
    public function send(Member $member): bool
    {
        if (blank($member->email)) {
            return false;
        }

        $token = Password::broker('members')->createToken($member);
        $member->notify(new MemberResetPassword($token, invite: true));

        return true;
    }
}
