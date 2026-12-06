<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\ActivityReport;
use App\Models\Gallery;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContentController extends Controller
{
    /** /gundem — haber, duyuru ve etkinlikler tek akışta */
    public function feed(): View
    {
        return view('site.posts.index', [
            'tag' => null,
            'active' => 'all',
            'title' => 'Haber ve Etkinlikler',
            'tags' => $this->extraTags(),
            'posts' => Post::published()->with('media', 'tags')->latest('published_at')->paginate(12),
        ]);
    }

    /** Sistem etiketleri sekme olarak gösterildiği için yalnızca özel etiketler listelenir. */
    private function extraTags()
    {
        return Tag::whereHas('posts', fn ($q) => $q->published())
            ->whereNotIn('slug', [Tag::NEWS, Tag::ANNOUNCEMENT, Tag::EVENT])->orderBy('name')->get();
    }

    /** /haberler */
    public function posts(): View
    {
        return $this->tagIndex(Tag::NEWS, 'Haberler');
    }

    /** /duyurular */
    public function announcements(): View
    {
        return $this->tagIndex(Tag::ANNOUNCEMENT, 'Duyurular');
    }

    /** /etiket/{tag} */
    public function tag(Tag $tag): View
    {
        return $this->tagIndex($tag->slug, $tag->name);
    }

    public function post(Post $post): View
    {
        abort_unless(Post::published()->whereKey($post->id)->exists(), 404);

        return view('site.posts.show', [
            'post' => $post->load('tags', 'media'),
            'related' => Post::published()->whereKeyNot($post->id)->latest('published_at')->with('media', 'tags')->take(3)->get(),
        ]);
    }

    public function events(Request $request): View
    {
        $past = $request->boolean('gecmis');

        return view('site.events.index', [
            'active' => Tag::EVENT,
            'past' => $past,
            'events' => Post::published()->withTag(Tag::EVENT)
                ->when($past,
                    fn ($q) => $q->where('starts_at', '<', now())->orderByDesc('starts_at'),
                    fn ($q) => $q->upcoming())
                ->with('media')
                ->paginate(12)
                ->withQueryString(),
        ]);
    }

    /** Eski /duyuru/{slug}, /etkinlik/{slug} ve /haberler/kategori/{slug} adreslerini yeni adreslere taşır. */
    public function legacyPost(string $slug): RedirectResponse
    {
        return redirect()->route('posts.show', $slug, 301);
    }

    public function legacyCategory(string $slug): RedirectResponse
    {
        return redirect()->route('posts.tag', $slug, 301);
    }

    private function tagIndex(string $slug, string $title): View
    {
        $tag = Tag::where('slug', $slug)->first();

        return view('site.posts.index', [
            'tag' => $tag,
            'active' => $slug,
            'title' => $title,
            'tags' => $this->extraTags(),
            'posts' => Post::published()
                ->when($tag, fn ($q) => $q->whereHas('tags', fn ($t) => $t->whereKey($tag->id)), fn ($q) => $q->whereRaw('0 = 1'))
                ->with('media', 'tags')
                ->latest('published_at')
                ->paginate(12),
        ]);
    }

    public function galleries(): View
    {
        return view('site.galleries.index', [
            'galleries' => Gallery::published()->with('media')->latest('published_at')->paginate(12),
        ]);
    }

    public function gallery(Gallery $gallery): View
    {
        abort_unless(Gallery::published()->whereKey($gallery->id)->exists(), 404);

        return view('site.galleries.show', ['gallery' => $gallery->load('media')]);
    }

    public function reports(): View
    {
        return view('site.reports', [
            'reports' => ActivityReport::published()->with('media')->orderByDesc('year')->get(),
        ]);
    }
}
