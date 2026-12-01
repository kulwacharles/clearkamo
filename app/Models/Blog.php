<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
class Blog extends Model
{
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($post) {
            $post->slug = Str::slug($post->title);
        });
                // When updating (only if title changed)
        static::updating(function ($post) {
            if ($post->isDirty('title')) {
                $post->slug = Str::slug($post->title);
            }
        });
    }

    protected $casts = ['published_on' => 'date'];

    /** Date shown to visitors, set in Admin → News & Updates. */
    public function date(): ?\Illuminate\Support\Carbon
    {
        return $this->published_on ?? $this->created_at;
    }
}
