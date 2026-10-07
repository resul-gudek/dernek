<?php

namespace App\Http\Controllers\Site;

use App\Enums\MemberStatus;
use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Member;
use App\Rules\TurkishNationalId;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FormController extends Controller
{
    public function contact(): View
    {
        return view('site.contact');
    }

    public function sendContact(Request $request): RedirectResponse
    {
        // Basit bot tuzağı: gizli alan doluysa sessizce kabul et.
        if (filled($request->input('website'))) {
            return back()->with('success', 'Mesajınız alındı.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'required_without:phone', 'email', 'max:150'],
            'phone' => ['nullable', 'required_without:email', 'string', 'max:20'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::create($data + ['ip' => $request->ip()]);

        return back()->with('success', 'Mesajınız alındı. En kısa sürede dönüş yapacağız.');
    }

    public function application(): View
    {
        return view('site.application');
    }

    public function submitApplication(Request $request): RedirectResponse
    {
        if (filled($request->input('website'))) {
            return back()->with('success', 'Başvurunuz alındı.');
        }

        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'national_id' => ['required', new TurkishNationalId, function (string $attribute, $value, Closure $fail) {
                if (Member::withTrashed()->whereNationalId($value)->exists()) {
                    $fail('Bu T.C. kimlik numarasıyla daha önce başvuru yapılmış. Lütfen dernekle iletişime geçin.');
                }
            }],
            'birth_date' => ['nullable', 'date', 'before:-15 years'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:150', 'unique:members,email'],
            'occupation' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:50'],
            'district' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:500'],
            'kvkk' => ['accepted'],
        ], [
            'kvkk.accepted' => 'KVKK aydınlatma metnini onaylamanız gerekir.',
            'email.unique' => 'Bu e-posta adresiyle kayıtlı bir üye var.',
            'birth_date.before' => 'Doğum tarihinizi kontrol edin.',
        ]);

        unset($data['kvkk']);

        Member::create($data + [
            'status' => MemberStatus::Candidate,
            'kvkk_accepted_at' => now(),
        ]);

        return redirect()->route('application')->with('success', 'Başvurunuz alındı. Yönetim kurulu onayından sonra sizinle iletişime geçilecektir.');
    }
}
