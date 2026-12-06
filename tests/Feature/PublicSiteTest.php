<?php

namespace Tests\Feature;

use App\Enums\MemberStatus;
use App\Models\ContactMessage;
use App\Models\Member;
use App\Models\Page;
use App\Models\Post;
use App\Models\Tag;
use App\Models\VolunteerApplication;
use App\Settings\GeneralSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
            '/uyelik-basvurusu', '/kvkk', '/ara?q=Piknik', '/uye/giris', '/sitemap.xml',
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
