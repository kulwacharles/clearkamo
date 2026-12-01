<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** A news post without a slug cannot be opened by visitors. */
return new class extends Migration
{
    public function up(): void
    {
        foreach (DB::table('blogs')->where(fn ($query) => $query->whereNull('slug')->orWhere('slug', ''))->get() as $post) {
            $slug = Str::slug($post->title) ?: 'news';
            if (DB::table('blogs')->where('slug', $slug)->exists()) {
                $slug .= '-'.$post->id;
            }
            DB::table('blogs')->where('id', $post->id)->update(['slug' => $slug]);
        }
    }

    public function down(): void
    {
        // Slugs are kept.
    }
};
