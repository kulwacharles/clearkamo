<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
class Service extends Model
{
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($record) {
            $record->sort_order ??= (int) static::max('sort_order') + 1;
        });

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
}
