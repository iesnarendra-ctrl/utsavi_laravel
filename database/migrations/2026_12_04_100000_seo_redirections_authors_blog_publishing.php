<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * SEO / blog fixes (2026-12-04)
 * - redirections table (admin Redirection module was missing its table)
 * - authors table + default author (owner, facts only from the About page)
 * - blogs: author_id, publish_status (draft/scheduled/published), published_at (UTC), last_updated_at
 * - blog content: internal http://uthsavi.com/ links -> https://www.uthsavi.com/
 * Safe to run more than once (checks before every change). Backup of blogs: table bak20261204_blogs.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('redirections')) {
            Schema::create('redirections', function (Blueprint $table) {
                $table->id();
                $table->string('old_url', 500);
                $table->string('new_url', 500);
                $table->tinyInteger('status')->default(1);
                $table->timestamps();
            });
            DB::statement('CREATE INDEX redirections_old_url_index ON redirections (old_url(191))');
        }

        if (!Schema::hasTable('authors')) {
            Schema::create('authors', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->string('designation')->nullable();
                $table->string('photo')->nullable();
                $table->text('short_bio')->nullable();
                $table->longText('full_bio')->nullable();
                $table->text('expertise')->nullable();
                $table->string('languages')->nullable();
                $table->text('social_links')->nullable();
                $table->tinyInteger('is_default')->default(0);
                $table->tinyInteger('status')->default(1);
                $table->timestamps();
            });
        }

        Schema::table('blogs', function (Blueprint $table) {
            if (!Schema::hasColumn('blogs', 'author_id')) { $table->unsignedBigInteger('author_id')->nullable()->index(); }
            if (!Schema::hasColumn('blogs', 'publish_status')) { $table->string('publish_status', 20)->default('published')->index(); }
            if (!Schema::hasColumn('blogs', 'published_at')) { $table->dateTime('published_at')->nullable()->index(); }
            if (!Schema::hasColumn('blogs', 'last_updated_at')) { $table->dateTime('last_updated_at')->nullable(); }
        });

        // Default author = owner named on the About page (only facts written on the site)
        $authorId = DB::table('authors')->where('slug', 'sonika-singh')->value('id');
        if (!$authorId) {
            $photo = DB::table('contants')->where('title', 12)->value('image');
            $authorId = DB::table('authors')->insertGetId([
                'name' => 'Sonika Singh',
                'slug' => 'sonika-singh',
                'designation' => 'Founder, Uthsavi',
                'photo' => $photo ? 'contant_images/' . $photo : null,
                'short_bio' => 'Sonika Singh is the founder of Uthsavi, a bespoke wood furniture design company based in Jaipur, India.',
                'full_bio' => 'Kolkata-born and with a career in Delhi, Sonika Singh now leads Uthsavi in Jaipur, Rajasthan. She founded Uthsavi to partner with regional artisans and channel the rich tradition of Indian woodwork into handcrafted furniture. Under her leadership, Uthsavi designs furniture in-house, produces it locally and curates personalised luxury interiors that blend the past with the present.',
                'expertise' => 'Bespoke solid wood furniture design, Collaboration with regional artisans, Personalised luxury interiors',
                'languages' => null,
                'social_links' => null,
                'is_default' => 1,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        DB::table('blogs')->whereNull('author_id')->update(['author_id' => $authorId]);

        // Existing blogs keep their visible date: published_at = blog_date (else created_at)
        DB::table('blogs')->whereNull('published_at')->orderBy('id')->get(['id', 'blog_date', 'created_at', 'updated_at'])
            ->each(function ($b) {
                DB::table('blogs')->where('id', $b->id)->update([
                    'published_at' => $b->blog_date ?: $b->created_at,
                    'last_updated_at' => $b->updated_at ?: ($b->blog_date ?: $b->created_at),
                ]);
            });

        DB::statement("UPDATE blogs SET description = REPLACE(description, 'http://uthsavi.com/', 'https://www.uthsavi.com/') WHERE description LIKE '%http://uthsavi.com/%'");
    }

    public function down(): void
    {
        // Columns/tables are left in place on purpose (content depends on them). Restore from bak20261204_blogs if needed.
    }
};
