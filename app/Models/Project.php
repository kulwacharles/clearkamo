<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Project extends Model
{
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($record) {
            $record->sort_order ??= (int) static::max('sort_order') + 1;
        });

        static::creating(function ($project) {
            $project->slug = Str::slug(self::nameForSlug($project));
        });

        static::updating(function ($project) {
            if ($project->isDirty('title') || $project->isDirty('project_name')) {
                $project->slug = Str::slug(self::nameForSlug($project));
            }
        });
    }

    private static function nameForSlug(self $project): string
    {
        return (string) ($project->title ?? $project->project_name ?? '');
    }

    public function galleryPhotos(): HasMany
    {
        return $this->hasMany(GalleryPhoto::class)->orderBy('sort_order')->orderBy('id');
    }
}
