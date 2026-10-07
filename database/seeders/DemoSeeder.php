<?php

namespace Database\Seeders;

use App\Enums\MemberStatus;
use App\Enums\PaymentMethod;
use App\Models\DuesPeriod;
use App\Models\Member;
use App\Models\MessageTemplate;
use App\Models\Page;
use App\Models\Post;
use App\Models\Tag;
use App\Services\DuesService;
use Illuminate\Database\Seeder;

/**
 * Geliştirme / tanıtım için örnek veri: php artisan db:seed --class=DemoSeeder
 */
class DemoSeeder extends Seeder
{
    public function run(DuesService $dues): void
    {
        Member::factory()->count(25)->create();
        Member::factory()->count(3)->create(['status' => MemberStatus::Candidate]);

        $demo = Member::factory()->create([
            'first_name' => 'Demo',
            'last_name' => 'Üye',
            'email' => 'uye@dernek.test',
            'password' => 'password',
            'status' => MemberStatus::Active,
        ]);

        $lastYear = DuesPeriod::create(['name' => (now()->year - 1).' Yıllık Aidat', 'year' => now()->year - 1, 'amount' => 600, 'due_date' => now()->subYear()->endOfYear()]);
        $thisYear = DuesPeriod::create(['name' => now()->year.' Yıllık Aidat', 'year' => now()->year, 'amount' => 750, 'due_date' => now()->endOfYear()]);
        $dues->generateForPeriod($lastYear);
        $dues->generateForPeriod($thisYear);

        // Üyelerin bir kısmı geçen yılın aidatını ödemiş olsun
        $lastYear->dues()->with('member')->inRandomOrder()->take(15)->get()
            ->each(fn ($due) => $due->member->is($demo) ?: $dues->recordManualPayment($due->member, collect([$due]), PaymentMethod::Cash));

        Page::create(['title' => 'Hakkımızda', 'slug' => 'hakkimizda', 'content' => '<p>Derneğimiz gençlerin sosyal, kültürel ve mesleki gelişimine katkı sağlamak amacıyla kurulmuştur.</p>']);
        Page::create(['title' => 'Yönetim Kurulu', 'slug' => 'yonetim-kurulu', 'content' => '<p>Yönetim kurulu üyelerimiz...</p>']);

        $tag = fn (string $slug) => Tag::where('slug', $slug)->value('id');

        foreach (range(1, 6) as $i) {
            Post::create([
                'title' => "Örnek haber başlığı {$i}",
                'excerpt' => 'Haberin kısa özeti burada yer alır.',
                'content' => '<p>Haber içeriği. Panelden düzenleyebilirsiniz.</p>',
                'published_at' => now()->subDays($i * 3),
            ])->tags()->attach($tag(Tag::NEWS));
        }

        Post::create(['title' => 'Olağan Genel Kurul Duyurusu', 'content' => '<p>Olağan genel kurulumuz yapılacaktır. Tüm üyelerimiz davetlidir.</p>', 'published_at' => now()])
            ->tags()->attach($tag(Tag::ANNOUNCEMENT));
        Post::create(['title' => 'Tanışma Toplantısı', 'content' => '<p>Yeni üyelerimizle tanışma toplantısı.</p>', 'location' => 'Dernek Merkezi', 'starts_at' => now()->addDays(10)->setTime(19, 0), 'published_at' => now()])
            ->tags()->attach($tag(Tag::EVENT));

        MessageTemplate::create(['name' => 'Aidat hatırlatma (SMS)', 'channel' => 'sms', 'body' => 'Sayın {ad_soyad}, {borc} tutarında ödenmemiş aidatınız bulunmaktadır. Online ödeme: {odeme_linki} - {dernek}']);
        MessageTemplate::create(['name' => 'Genel kurul daveti (E-posta)', 'channel' => 'email', 'subject' => '{dernek} Genel Kurul Daveti', 'body' => "Sayın {ad_soyad},\n\nOlağan genel kurulumuza davetlisiniz.\n\nSaygılarımızla,\n{dernek}"]);
    }
}
