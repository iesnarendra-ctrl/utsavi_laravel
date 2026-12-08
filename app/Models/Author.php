<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    protected $table = 'authors';
    protected $guarded = [];

    public function blogs()
    {
        return $this->hasMany(Blog::class, 'author_id');
    }

    public static function defaultAuthor()
    {
        try {
            return static::where('is_default', 1)->where('status', 1)->first() ?: static::where('status', 1)->orderBy('id')->first();
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function photoUrl()
    {
        if (empty($this->photo)) {
            return null;
        }
        return preg_match('~^https?://~i', $this->photo) ? $this->photo : asset($this->photo);
    }

    public function socialList()
    {
        $out = [];
        foreach (preg_split('/[\r\n,]+/', (string) $this->social_links) as $u) {
            $u = trim($u);
            if ($u !== '' && filter_var($u, FILTER_VALIDATE_URL)) {
                $out[] = $u;
            }
        }
        return $out;
    }
}
