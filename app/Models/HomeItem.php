<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** Repeating home page cards: principles, offerings and highlighted projects. */
class HomeItem extends Model
{
    public const TYPES = ['project' => 'Highlighted Projects', 'offering' => 'Service Offerings', 'principle' => 'Who We Are Principles'];

    public const ICONS = ['target', 'layers', 'globe', 'check', 'shield', 'clock', 'send', 'pin'];

    protected $fillable = [
        'type', 'title', 'tag', 'icon', 'client', 'category', 'metric', 'metric_label', 'summary', 'bullets',
        'impact', 'quote', 'quote_author', 'image', 'image_caption', 'sort_order', 'status',
    ];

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
