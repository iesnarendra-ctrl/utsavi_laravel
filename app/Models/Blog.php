<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Blog extends Model
{
    use HasFactory;
    protected $guarded = [];

    protected static $__hasPublishCols = null;

    // True once the 2026-12-04 migration (publish_status / published_at / author_id) has run.
    public static function hasPublishColumns()
    {
        if (static::$__hasPublishCols === null) {
            try {
                static::$__hasPublishCols = Schema::hasColumn('blogs', 'publish_status') && Schema::hasColumn('blogs', 'published_at');
            } catch (\Throwable $e) {
                static::$__hasPublishCols = false;
            }
        }
        return static::$__hasPublishCols;
    }

    public function blogcats()
    {
        return $this->belongsTo(Blogcat::class, 'cat_id');
    }

    public function author()
    {
        return $this->belongsTo(Author::class, 'author_id');
    }

    function page_faqs()
    {
        return $this->hasMany(CatFaq::class, 'cat_id', 'id')->where('sec_id', 'blog')->orderBy('sort_order', 'ASC');
    }

    // Blogs visible to the public: active, and either Published, or Scheduled with a publish time that has passed.
    public function scopePubliclyVisible($query)
    {
        $t = $this->getTable();
        $query->where($t . '.status', 1);
        if (static::hasPublishColumns()) {
            $query->where(function ($q) use ($t) {
                $q->whereNull($t . '.publish_status')->orWhereIn($t . '.publish_status', ['published', 'scheduled']);
            })->where(function ($q) use ($t) {
                $q->whereNull($t . '.published_at')->orWhere($t . '.published_at', '<=', now());
            });
        }
        return $query;
    }

    // Same rule for one loaded blog (status is not checked here, matching the old detail-page behaviour).
    public function isPublished()
    {
        if (!static::hasPublishColumns()) {
            return true;
        }
        $st = $this->publish_status;
        if ($st !== null && !in_array($st, ['published', 'scheduled'], true)) {
            return false;
        }
        if (!empty($this->published_at) && \Carbon\Carbon::parse($this->published_at)->gt(now())) {
            return false;
        }
        return true;
    }

    // Status label for admin: Draft / Scheduled / Published
    public function publishLabel()
    {
        if (!static::hasPublishColumns()) {
            return 'Published';
        }
        if ($this->publish_status === 'draft') {
            return 'Draft';
        }
        if (!empty($this->published_at) && \Carbon\Carbon::parse($this->published_at)->gt(now())) {
            return 'Scheduled';
        }
        return 'Published';
    }
}
