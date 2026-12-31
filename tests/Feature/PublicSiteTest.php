<?php

namespace Tests\Feature;

use App\Enums\MemberStatus;
use App\Models\ContactMessage;
use App\Models\Member;
use App\Models\Page;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use App\Models\VolunteerApplication;
use App\Settings\GeneralSettings;
use Database\Seeders\SliderSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render(): void
    {
        $page = Page::create(['title' => 'Hakkımızda', 'content' => '<p>Biz<script>alert(1)</script></p>']);
        $post = Post::create(['title' => 'Çorlu Şubesi Açıldı', 'content' => '<p>Haber</p>', 'published_at' => now()->subHour()]);
        $announcement = Post::create(['title' => 'Genel Kurul', 'published_at' => now()]);
        $event = Post::create(['title' => 'Piknik', 'starts_at' => now()->addWeek(), 'published_at' => now()]);
        $post->tags()->attach(Tag::where('slug', Tag::NEWS)->value('id'));
        $announcement->tags()->attach(Tag::where('slug', Tag::ANNOUNCEMENT)->value('id'));
        $event->tags()->attach(Tag::where('slug', Tag::EVENT)->value('id'));

        $this->assertSame('corlu-subesi-acildi', $post->slug);

        foreach (['/', '/haberler', '/duyurular', '/etkinlikler', '/galeri', '/faaliyet-raporlari', '/iletisim',
            '/uyelik-basvurusu', '/kvkk', '/mekkeninfethi', '/ara?q=Piknik', '/uye/giris', '/sitemap.xml',
            route('posts.show', $post), route('posts.show', $announcement), route('posts.show', $event), route('posts.tag', 'haber')] as $url) {
            $this->get($url)->assertOk();
        }

        $this->get('/duyurular')->assertSee('Genel Kurul')->assertDontSee('Piknik');
        $this->get('/etkinlikler')->assertSee('Piknik')->assertDontSee('Genel Kurul');
        $this->get('/duyuru/'.$announcement->slug)->assertRedirect(route('posts.show', $announcement));

        $this->get(route('page', $page))->assertOk()->assertSee('Biz')->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_unpublished_and_future_content_is_hidden(): void
    {
        $draft = Post::create(['title' => 'Taslak', 'is_published' => false]);
        $future = Post::create(['title' => 'Gelecek', 'published_at' => now()->addDay()]);

        $this->get(route('posts.show', $draft))->assertNotFound();
        $this->get(route('posts.show', $future))->assertNotFound();
    }

    public function test_membership_application_creates_candidate(): void
    {
        $this->post(route('application.submit'), [
            'first_name' => 'Ali', 'last_name' => 'Yılmaz', 'national_id' => '10000000146',
            'phone' => '0532 111 22 33', 'email' => 'ali@example.com', 'kvkk' => '1',
        ])->assertRedirect(route('application'))->assertSessionHas('success');

        $member = Member::sole();
        $this->assertSame(MemberStatus::Candidate, $member->status);
        $this->assertNotNull($member->kvkk_accepted_at);

        // Aynı T.C. ile ikinci başvuru reddedilir
        $this->post(route('application.submit'), [
            'first_name' => 'Ali', 'last_name' => 'Yılmaz', 'national_id' => '10000000146', 'phone' => '5321112233', 'kvkk' => '1',
        ])->assertSessionHasErrors('national_id');
    }

    public function test_contact_form_stores_message(): void
    {
        $this->post(route('contact.send'), ['name' => 'Veli', 'email' => 'veli@example.com', 'message' => 'Merhaba'])
            ->assertSessionHas('success');

        $this->assertSame(1, ContactMessage::count());
    }

    public function test_volunteer_form_stores_application(): void
    {
        $this->get(route('volunteer'))->assertOk();

        $data = ['name' => 'Ayşe Kaya', 'phone' => '0532 111 22 33', 'level' => 'Lise', 'city' => 'Tekirdağ', 'kvkk' => '1'];

        $this->post(route('volunteer.submit'), $data)->assertRedirect(route('volunteer'))->assertSessionHas('success');
        $this->assertSame('Ayşe Kaya', VolunteerApplication::sole()->name);

        // Geçersiz telefon ve onaylanmamış aydınlatma metni reddedilir
        $this->post(route('volunteer.submit'), ['phone' => '<script>', 'kvkk' => null] + $data)->assertSessionHasErrors(['phone', 'kvkk']);
        // Bot tuzağı doluysa kayıt oluşmaz
        $this->post(route('volunteer.submit'), $data + ['website' => 'http://spam.test'])->assertSessionHas('success');
        $this->assertSame(1, VolunteerApplication::count());
    }

    public function test_draw_page_is_only_for_panel_users(): void
    {
        $this->get('/mekkeninfethi/cekilis')->assertRedirect(route('filament.admin.auth.login'));
        $this->actingAs(User::factory()->create())->get('/mekkeninfethi/cekilis')->assertForbidden();
        $this->actingAs($this->adminUser())->get('/mekkeninfethi/cekilis')->assertOk()->assertSee('Umre Çekilişi')->assertSee('noindex', false);
    }

    public function test_invitation_page_is_linked_from_home_slider(): void
    {
        (new SliderSeeder)->run();

        $this->get('/mekkeninfethi')->assertOk()->assertSee('noindex', false);
        $this->get('/')->assertOk()->assertSee('href="/mekkeninfethi"', false)->assertSee('Davetiye Al · E-Bilet');
        $this->get('/sitemap.xml')->assertOk()->assertDontSee('mekkeninfethi', false);
    }

    public function test_exam_notice_popup_and_slide_show_until_27_december(): void
    {
        (new SliderSeeder)->run();

        $this->travelTo('2026-12-27 23:30');
        $this->get('/')->assertOk()
            ->assertSee('id="notice-popup"', false)
            ->assertSee('Çorlu Ortaokulu')
            ->assertSee('Siyer-i Nebi Sınavı Çorlu’da');

        $this->travelTo('2026-12-28 00:00:01');
        $this->get('/')->assertOk()
            ->assertDontSee('id="notice-popup"', false)
            ->assertDontSee('notice-popup:', false);
    }

    public function test_invitation_numbers_are_not_skipped(): void
    {
        config(['services.mekkeninfethi_form' => ['id' => 'FORM123', 'name_field' => 'entry.1', 'phone_field' => 'entry.2', 'age_field' => 'entry.4', 'number_field' => 'entry.3']]);
        Http::fakeSequence('docs.google.com/*')->push('ok')->push('hata', 500)->push('ok')->push('ok');

        $register = fn (string $name) => $this->postJson(route('mekkeninfethi.store'), ['national_id' => $this->nationalId(crc32($name)), 'name' => $name, 'phone' => '0532 111 22 33', 'age' => 30, 'terms' => true]);

        $register('Ali Kaya')->assertJson(['number' => 1]);
        $register('Veli Kaya')->assertStatus(503); // Google reddetti: numara harcanmaz
        $register('Can Kaya')->assertJson(['number' => 2]);
        $register('Veli Kaya')->assertJson(['number' => 3]);
    }

    public function test_invitation_limit_per_phone(): void
    {
        config(['services.mekkeninfethi_form' => ['id' => 'FORM123', 'name_field' => 'entry.1', 'phone_field' => 'entry.2', 'age_field' => 'entry.4', 'number_field' => 'entry.3']]);
        Http::fake(['docs.google.com/*' => Http::response('ok')]);

        $register = fn (string $name, string $phone = '0532 111 22 33') => $this->postJson(route('mekkeninfethi.store'), ['national_id' => $this->nationalId(crc32($name)), 'name' => $name, 'phone' => $phone, 'age' => 30, 'terms' => true]);

        foreach (['Bir', 'İki', 'Üç', 'Dört', 'Beş', 'Altı'] as $name) {
            $register($name.' Kaya')->assertOk();
        }
        $register('Yedi Kaya', '+90 532 111 22 33')->assertStatus(422);
        $register('Bir Kaya')->assertOk()->assertJson(['number' => 1, 'existing' => true]); // mevcut davetiye yine alınır
        $register('Yedi Kaya', '0533 111 22 33')->assertJson(['number' => 7]); // reddedilen deneme numara harcamaz
    }

    public function test_invitation_rejects_a_national_id_used_twice(): void
    {
        config(['services.mekkeninfethi_form' => ['id' => 'FORM123', 'name_field' => 'entry.1', 'phone_field' => 'entry.2', 'age_field' => 'entry.4', 'number_field' => 'entry.3', 'national_field' => 'entry.5']]);
        Http::fakeSequence('docs.google.com/*')->push('hata', 500)->push('ok')->push('ok')->push('ok')->push('ok');

        $register = fn (string $name, string $id, string $phone = '0532 111 22 33') => $this->postJson(route('mekkeninfethi.store'), ['name' => $name, 'national_id' => $id, 'phone' => $phone, 'age' => 30, 'terms' => true]);
        $id = $this->nationalId(1);

        $register('Ali Kaya', '12345678901')->assertJsonValidationErrors('national_id');
        $register('Yanlış Ad', $id)->assertStatus(503); // Google'a yazılamayan kayıt T.C. numarasını tutmaz
        $register('Ali Kaya', $id)->assertOk()->assertJson(['number' => 1]);
        Http::assertSent(fn ($request) => str_contains($request->body(), 'entry.5='.$id));

        $register('Veli Kaya', $id, '0533 000 00 00')->assertStatus(422); // aynı T.C. başka kişi
        $register('Ali Kaya', $id)->assertOk()->assertJson(['number' => 1, 'existing' => true]);
        $register('Ali Kaya', $this->nationalId(2))->assertStatus(422);
        $register('Veli Kaya', $this->nationalId(2))->assertJson(['number' => 2]); // reddedilen deneme numara harcamaz
        $this->assertDatabaseMissing('invitation_registrations', ['national_hash' => $id]);

        // Yabancı uyruklu: pasaport numarası kabul edilir, farklı yazılışı ikinci davetiye vermez
        $foreign = fn (string $name, string $passport) => $this->postJson(route('mekkeninfethi.store'), ['name' => $name, 'foreign' => true, 'national_id' => $passport, 'phone' => '+963 944 123 456', 'age' => 30, 'terms' => true]);
        $foreign('John Smith', 'AB')->assertJsonValidationErrors('national_id');
        $foreign('John Smith', 'N 1234567')->assertOk()->assertJson(['number' => 3]);
        $foreign('Jane Smith', 'n-1234567')->assertStatus(422);
        $foreign('Jane Smith', $id)->assertStatus(422); // T.C. numarası bu seçenekle de tekrar kullanılamaz

        // Pasaport numarasını bilmeyen yabancı uyruklu: telefon tekildir
        $noPassport = fn (string $name, string $phone) => $this->postJson(route('mekkeninfethi.store'), ['name' => $name, 'foreign' => true, 'national_id' => '', 'phone' => $phone, 'age' => 30, 'terms' => true]);
        $noPassport('Omar Ali', '0532 111 22 33')->assertStatus(422); // telefonda başka davetiye var
        $noPassport('Omar Ali', '0555 000 00 01')->assertOk()->assertJson(['number' => 4]);
        $noPassport('Sara Ali', '+90 555 000 00 01')->assertStatus(422);
        $noPassport('Omar Ali', '0555 000 00 01')->assertOk()->assertJson(['number' => 4, 'existing' => true]);
    }

    /** Sıra numarasından geçerli (algoritmaya uyan) bir T.C. kimlik numarası üretir. */
    private function nationalId(int $seed): string
    {
        $d = array_map('intval', str_split((string) (100000000 + $seed % 899999999)));
        $d[] = ((($d[0] + $d[2] + $d[4] + $d[6] + $d[8]) * 7 - ($d[1] + $d[3] + $d[5] + $d[7])) % 10 + 10) % 10;
        $d[] = array_sum($d) % 10;

        return implode('', $d);
    }

    public function test_invitation_entry_is_written_to_google_form(): void
    {
        config(['services.mekkeninfethi_form' => ['id' => 'FORM123', 'name_field' => 'entry.1', 'phone_field' => 'entry.2', 'age_field' => 'entry.4', 'number_field' => 'entry.3']]);
        Http::fake(['docs.google.com/*' => Http::response('ok')]);

        $this->postJson(route('mekkeninfethi.store'), ['name' => ' ali  ışık ', 'national_id' => '10000000146', 'phone' => '0532 111 22 33', 'age' => 30, 'terms' => true])
            ->assertOk()->assertJson(['ok' => true, 'number' => 1]);

        Http::assertSent(fn ($request) => $request->url() === 'https://docs.google.com/forms/d/e/FORM123/formResponse'
            && $request->body() === http_build_query(['entry.1' => 'ALİ IŞIK', 'entry.2' => '0532 111 22 33', 'entry.4' => '30', 'entry.3' => '0001']));

        // Her yeni kayıt sıradaki numarayı alır
        $this->postJson(route('mekkeninfethi.store'), ['name' => 'Veli Kaya', 'national_id' => '10000000214', 'phone' => '0533 222 33 44', 'age' => 16, 'guardian' => 'Ahmet Kaya 0532 000 00 00', 'terms' => true])->assertJson(['number' => 2]);
        Http::assertSent(fn ($request) => str_contains(urldecode($request->body()), 'entry.4=16 — Veli: Ahmet Kaya 0532 000 00 00'));
        // Aynı ad + telefon (farklı yazılsa da) mevcut numarayı alır ve forma ikinci satır yazılmaz
        $this->postJson(route('mekkeninfethi.store'), ['name' => 'ALİ ışık', 'national_id' => '10000000146', 'phone' => '+90 532 111 22 33', 'age' => 30, 'terms' => true])
            ->assertJson(['number' => 1, 'existing' => true]);
        Http::assertSentCount(2);
        // Aynı telefondaki farklı isim yeni kayıttır
        $this->postJson(route('mekkeninfethi.store'), ['name' => 'Ayşe Işık', 'national_id' => '10000000382', 'phone' => '0532 111 22 33', 'age' => 28, 'terms' => true])
            ->assertJson(['number' => 3, 'existing' => false]);
        Http::assertSentCount(3);

        // Geçersiz girişler Google'a gönderilmez
        $this->postJson(route('mekkeninfethi.store'), ['name' => 'Al', 'national_id' => '10000000450', 'phone' => 'abc'])->assertJsonValidationErrors(['name', 'phone', 'age', 'terms']);
        // Ad soyad iki kelime ve yalnızca harf olmalı (tabloya formül yazılamaz); bot tuzağı doluysa kayıt alınmaz
        foreach (['Ali', '=HYPERLINK("x") a', 'Ali 123'] as $bad) {
            $this->postJson(route('mekkeninfethi.store'), ['name' => $bad, 'national_id' => '10000000528', 'phone' => '0536 111 22 33', 'age' => 30, 'terms' => true])->assertJsonValidationErrors(['name']);
        }
        $this->postJson(route('mekkeninfethi.store'), ['name' => 'Bot Kaya', 'national_id' => '10000000696', 'phone' => '0536 111 22 33', 'age' => 30, 'terms' => true, 'website' => 'http://spam.test'])->assertStatus(503);
        // 18 yaşından küçükse veli bilgisi zorunludur
        $this->postJson(route('mekkeninfethi.store'), ['name' => 'Can Kaya', 'national_id' => '10000000764', 'phone' => '0534 111 22 33', 'age' => 15])->assertJsonValidationErrors(['guardian']);
        Http::assertSentCount(3);

        // "Davetiye No" sorusu tanımlı değilse numara ad hücresine yazılır
        config(['services.mekkeninfethi_form' => ['id' => 'FORM456', 'name_field' => 'entry.1', 'phone_field' => 'entry.2', 'age_field' => 'entry.4', 'number_field' => null]]);
        $this->postJson(route('mekkeninfethi.store'), ['name' => 'Can Demir', 'national_id' => '10000000832', 'phone' => '0535 111 22 33', 'age' => 30, 'terms' => true])->assertOk();
        Http::assertSent(fn ($request) => str_contains(urldecode($request->body()), 'entry.1=0004 - CAN DEMİR') && ! str_contains($request->body(), 'entry.3'));
    }

    public function test_invitation_fails_when_google_form_does_not_record(): void
    {
        // Google kaydı reddederse veya ayar eksikse misafire hata döner (davetiye kayıtsız verilmez)
        config(['services.mekkeninfethi_form' => ['id' => 'FORM123', 'name_field' => 'entry.1', 'phone_field' => 'entry.2', 'age_field' => 'entry.4', 'number_field' => 'entry.3']]);
        Http::fake(['docs.google.com/*' => Http::response('', 400)]);
        $this->postJson(route('mekkeninfethi.store'), ['name' => 'Ali Işık', 'national_id' => '10000009088', 'phone' => '0532 111 22 33', 'age' => 30, 'terms' => true])->assertStatus(503);

        config(['services.mekkeninfethi_form.id' => null]);
        $this->postJson(route('mekkeninfethi.store'), ['name' => 'Ali Işık', 'national_id' => '10000009088', 'phone' => '0532 111 22 33', 'age' => 30, 'terms' => true])->assertStatus(503);
    }

    public function test_responses_carry_security_headers_and_sitemap_lists_new_pages(): void
    {
        $this->get('/')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

        $this->get('/sitemap.xml')->assertOk()->assertSee(route('volunteer'))->assertSee(route('feed'));
    }

    public function test_maintenance_mode_blocks_visitors_but_not_admins(): void
    {
        $settings = app(GeneralSettings::class);
        $settings->maintenance_mode = true;
        $settings->save();

        $this->get('/')->assertStatus(503);
        $this->actingAs($this->adminUser())->get('/')->assertOk();
    }
}
