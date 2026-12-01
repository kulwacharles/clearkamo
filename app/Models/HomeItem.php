<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/** Repeating home page cards: principles, offerings and highlighted projects. */
class HomeItem extends Model
{
    public const ICONS = ['target', 'layers', 'globe', 'check', 'shield', 'clock', 'send', 'pin'];

    protected $fillable = [
        'type', 'title', 'tag', 'icon', 'client', 'category', 'metric', 'metric_label', 'summary', 'bullets',
        'impact', 'quote', 'quote_author', 'image', 'image_caption', 'note', 'cta_label', 'sort_order', 'status',
        'location', 'period', 'challenge', 'approach', 'results', 'details',
    ];

    protected static function booted(): void
    {
        // The address of a project page never changes once set, so shared links keep working.
        static::saving(function (self $item) {
            if ($item->type !== 'project' || filled($item->slug)) {
                return;
            }
            $item->slug = $base = Str::slug($item->title) ?: 'project';
            for ($n = 2; static::where('slug', $item->slug)->exists(); $n++) {
                $item->slug = $base.'-'.$n;
            }
        });
    }

    public function galleryPhotos(): HasMany
    {
        return $this->hasMany(GalleryPhoto::class)->orderBy('sort_order')->orderBy('id');
    }

    public function scopeOfType(Builder $query, string $type): void
    {
        $query->where('type', $type)->orderBy('sort_order')->orderBy('id');
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('status', 'published');
    }

    public function bulletLines(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $this->bullets))));
    }
}
