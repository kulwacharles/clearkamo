<?php

use App\Support\Social;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Social media links move from Contact us to their own admin screen.
 * Links already saved there are copied and switched on. Safe to run again.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('site_contents') || DB::table('site_contents')->where('key', 'social_facebook_url')->exists()) {
            return;
        }

        $contact = Schema::hasTable('contacts') ? DB::table('contacts')->orderBy('id')->first() : null;
        $saved = ['facebook' => $contact?->facebook, 'instagram' => $contact?->instagram, 'linkedin' => $contact?->linkedin, 'x' => $contact?->twitter, 'youtube' => $contact?->youtube];

        foreach (Social::PLATFORMS as $key => [, $urlKey, $showKey]) {
            $url = rtrim(trim((string) ($saved[$key] ?? '')), '#');
            $url = Social::valid($url) ? $url : '';
            foreach ([$urlKey => $url, $showKey => $url === '' ? '0' : '1'] as $setting => $value) {
                DB::table('site_contents')->insert(['key' => $setting, 'value' => $value, 'created_at' => now(), 'updated_at' => now()]);
            }
        }
    }

    public function down(): void
    {
        // The settings stay; the old contact columns were not changed.
    }
};
