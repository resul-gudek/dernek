<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Page;
use App\Models\Post;
use App\Models\Slider;
use App\Settings\GeneralSettings;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        return view('site.home', [
            'sliders' => Slider::where('is_active', true)->orderBy('sort')->with('media')->get(),
            // Gündem: öne çıkanlar, sonra tarihi olan içerikler en güncelden eskiye (etkinlikte etkinlik tarihi,
            // haberde yayın tarihi); belirli tarihi olmayan düzenli etkinlikler en sonda.
            'posts' => Post::published()->with('media', 'tags')
                ->orderByDesc('is_featured')
                ->orderByRaw('CASE WHEN starts_at IS NULL AND recurrence IS NOT NULL THEN 1 ELSE 0 END')
                ->orderByRaw('COALESCE(starts_at, published_at) DESC')
                ->take(4)->get(),
            'galleries' => Gallery::published()->with('media')->latest('published_at')->take(4)->get(),
        ]);
    }

    public function page(Page $page): View
    {
        abort_unless($page->is_published, 404);

        return view('site.page', ['page' => $page]);
    }

    public function kvkk(GeneralSettings $settings): View
    {
        return view('site.kvkk', ['text' => $settings->kvkk_text]);
    }

    public function search(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $results = collect();

        if (mb_strlen($q) >= 3) {
            $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $q).'%';

            $results = collect()
                ->merge(Post::published()->with('tags')->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('content', 'like', $like))->take(40)->get()
                    ->map(fn ($p) => ['type' => $p->tags->first()?->name ?? 'İçerik', 'title' => $p->title, 'url' => route('posts.show', $p), 'date' => $p->starts_at ?? $p->published_at]))
                ->merge(Page::published()->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('content', 'like', $like))->take(20)->get()
                    ->map(fn ($p) => ['type' => 'Sayfa', 'title' => $p->title, 'url' => route('page', $p), 'date' => null]));
        }

        return view('site.search', ['q' => $q, 'results' => $results]);
    }

    public function sitemap(): Response
    {
        // Yalnızca adres için gereken sütunlar çekilir (içerik gövdeleri belleğe alınmaz).
        $columns = ['id', 'slug', 'updated_at'];

        $urls = collect([route('home'), route('feed'), route('posts.index'), route('announcements.index'), route('events.index'),
            route('galleries.index'), route('reports.index'), route('contact'), route('volunteer'), route('application'), route('kvkk')])
            ->map(fn ($url) => ['loc' => $url, 'lastmod' => null])
            ->merge(Page::published()->get($columns)->map(fn ($m) => ['loc' => route('page', $m), 'lastmod' => $m->updated_at]))
            ->merge(Post::published()->get($columns)->map(fn ($m) => ['loc' => route('posts.show', $m), 'lastmod' => $m->updated_at]))
            ->merge(Gallery::published()->get($columns)->map(fn ($m) => ['loc' => route('galleries.show', $m), 'lastmod' => $m->updated_at]));

        return response()->view('site.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml')
            ->header('Cache-Control', 'public, max-age=3600');
    }
}
