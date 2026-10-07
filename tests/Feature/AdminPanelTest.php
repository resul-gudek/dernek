<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Filament\Resources\Campaigns\CampaignResource;
use App\Filament\Resources\Members\MemberResource;
use App\Filament\Resources\Posts\PostResource;
use App\Models\Campaign;
use App\Models\Due;
use App\Models\Member;
use App\Models\Post;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_open_every_admin_page(): void
    {
        $member = Member::factory()->create();
        Due::factory()->for($member)->create();
        $post = Post::create(['title' => 'Haber']);
        $campaign = Campaign::create(['title' => 'K', 'channel' => 'sms', 'body' => 'x', 'audience' => 'all']);

        $this->actingAs($this->adminUser());

        $urls = ['/yonetim'];
        foreach (Filament::getPanel('admin')->getResources() as $resource) {
            foreach (['index', 'create'] as $page) {
                if ($resource::hasPage($page)) {
                    $urls[] = $resource::getUrl($page);
                }
            }
        }
        foreach (Filament::getPanel('admin')->getPages() as $page) {
            $urls[] = $page::getUrl();
        }
        $urls[] = MemberResource::getUrl('edit', ['record' => $member]);
        $urls[] = CampaignResource::getUrl('view', ['record' => $campaign]);
        $urls[] = PostResource::getUrl('edit', ['record' => $post]);

        foreach (array_unique($urls) as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_roles_restrict_resources(): void
    {
        $editor = $this->adminUser(Role::Editor);

        $this->actingAs($editor)->get(MemberResource::getUrl('index'))->assertForbidden();
        $this->actingAs($editor)->get(PostResource::getUrl('index'))->assertOk();
        $this->actingAs($editor)->get('/yonetim/ayarlar/paytr')->assertForbidden();
    }

    public function test_user_without_role_cannot_access_panel(): void
    {
        $this->actingAs(User::factory()->create())->get('/yonetim')->assertForbidden();
    }
}
