<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Haber, duyuru ve etkinlik tek "posts" tablosunda toplanır; ayrım etiketlerle yapılır.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        Schema::create('post_tag', function (Blueprint $table) {
            $table->foreignId('post_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained()->cascadeOnDelete();
            $table->primary(['post_id', 'tag_id']);
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->dateTime('starts_at')->nullable()->index();
            $table->dateTime('ends_at')->nullable();
            $table->string('location')->nullable();
        });

        $now = now();
        $tagId = [];
        foreach (['haber' => 'Haber', 'duyuru' => 'Duyuru', 'etkinlik' => 'Etkinlik'] as $slug => $name) {
            $tagId[$slug] = DB::table('tags')->insertGetId(['name' => $name, 'slug' => $slug, 'created_at' => $now, 'updated_at' => $now]);
        }

        // Kategoriler -> etiketler (sistem etiketleriyle aynı slug'a sahipse o etikete bağlanır)
        $categoryTag = [];
        foreach (DB::table('post_categories')->get() as $category) {
            $categoryTag[$category->id] = $tagId[$category->slug] ?? DB::table('tags')->insertGetId([
                'name' => $category->name, 'slug' => $category->slug, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        foreach (DB::table('posts')->get() as $post) {
            $tags = [$tagId['haber']];
            if ($post->post_category_id) {
                $tags[] = $categoryTag[$post->post_category_id];
            }
            DB::table('post_tag')->insert(collect(array_unique($tags))->map(fn ($t) => ['post_id' => $post->id, 'tag_id' => $t])->all());
        }

        $uniqueSlug = function (string $slug) {
            $candidate = $slug;
            for ($i = 2; DB::table('posts')->where('slug', $candidate)->exists(); $i++) {
                $candidate = "{$slug}-{$i}";
            }

            return $candidate;
        };

        foreach (DB::table('announcements')->get() as $a) {
            $id = DB::table('posts')->insertGetId([
                'title' => $a->title, 'slug' => $uniqueSlug($a->slug ?: Str::slug($a->title, '-', 'tr')),
                'content' => $a->content, 'is_published' => $a->is_published,
                'published_at' => $a->published_at ?? $a->created_at, 'created_at' => $a->created_at, 'updated_at' => $a->updated_at,
            ]);
            DB::table('post_tag')->insert(['post_id' => $id, 'tag_id' => $tagId['duyuru']]);
        }

        foreach (DB::table('events')->get() as $e) {
            $id = DB::table('posts')->insertGetId([
                'title' => $e->title, 'slug' => $uniqueSlug($e->slug ?: Str::slug($e->title, '-', 'tr')),
                'content' => $e->description, 'is_published' => $e->is_published,
                'starts_at' => $e->starts_at, 'ends_at' => $e->ends_at, 'location' => $e->location,
                'published_at' => $e->created_at, 'created_at' => $e->created_at, 'updated_at' => $e->updated_at,
            ]);
            DB::table('post_tag')->insert(['post_id' => $id, 'tag_id' => $tagId['etkinlik']]);
            DB::table('media')->where('model_type', 'App\\Models\\Event')->where('model_id', $e->id)
                ->update(['model_type' => 'App\\Models\\Post', 'model_id' => $id]);
        }

        Schema::table('posts', function (Blueprint $table) {
            $table->dropConstrainedForeignId('post_category_id');
        });

        Schema::drop('post_categories');
        Schema::drop('announcements');
        Schema::drop('events');
    }

    public function down(): void
    {
        throw new RuntimeException('Bu birleştirme geri alınamaz.');
    }
};
