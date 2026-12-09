<?php

use App\Support\Photo;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

/**
 * Client comments on the website (December 2026).
 * Each change is made only where the old wording or photo is still in place,
 * so anything already changed in the admin is left alone. Safe to run again.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Partners can be listed by name only, without a logo.
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE clients MODIFY image VARCHAR(255) NULL');
        }
        $this->texts();
        $this->records();
        $this->photos();
        if (app()->bound('site-content.values')) {
            app()->forgetInstance('site-content.values');
        }
    }

    private function texts(): void
    {
        if (! Schema::hasTable('site_contents')) {
            return;
        }

        // key => [old value, new value]
        $changes = [
            'hero_primary' => ['Book an Advisory Call', ''],
            'partners_title' => ['Trusted Delivery Partner for Governments, Development Banks & Multilateral Programs', ''],
            'logos_title' => ['Our Clients & Partners', 'Clients and Partners'],
            'logos_layout' => ['grid', 'slide'],
            'logos_speed' => ['40', '70'],
            'who_number' => ['01 ·', ''], 'who_eyebrow' => ['Institutional Foundation', ''],
            'services_number' => ['02 ·', ''], 'services_eyebrow' => ['Advisory Capabilities', ''],
            'projects_number' => ['03 //', ''], 'projects_eyebrow' => ['Proven Track Record', ''],
            'resources_number' => ['04 //', ''], 'resources_eyebrow' => ['Evidence & Policy Insights', ''],
            'contacts_number' => ['05 //', ''], 'contacts_eyebrow' => ['Direct Engagement', ''],
            'about_eyebrow' => ['ABOUT OUR COMPANY', ''],
            'team_eyebrow' => ['OUR TEAM', 'Key People'],
            'challenge_title' => ['The Real-World Delivery Challenge', 'The Delivery Challenge'],
            'challenge_text' => [
                'Strategies are often technically sound and funded, yet underperform in delivery. Organisations can control inputs and outputs far more easily than outcomes — and outcomes and results are controlled by the choices and daily actions of final customers and end-users, frontline teams, suppliers, regulators and many others.',
                'Strategies are often technically sound and funded, yet underperform in delivery. Organisations can control inputs and outputs far more easily than outcomes — yet it is the outcome, the choices and actions of final customers, end users, and front line teams and others that control success.',
            ],
            'resources_text' => ['Downloadable national sanitation handbooks, emergency pandemic blueprints, and peer-reviewed behavioral research notes.', 'Resources with contributions by CLEARKAMO and associated individuals'],
            'approach_numbers' => ['1', '0'],
            'values_numbers' => ['1', '0'],
            // Inquiry and book-a-call forms.
            'call_name' => ['Your Full Name & Title *', 'Full Name *'],
            'form_name' => ['Your Name & Title *', 'Full Name *'],
            'form_name_hint' => ['e.g. Dr. Amani Mwita, Director', 'e.g. Amani Mwita'],
            'form_org' => ['Organisation / Ministry *', 'Organisation *'],
            'call_focus' => ["WASH System Delivery\nPublic Health Adoption\nStrategy Redesign\nRequest Quotation / ToR", ''],
            'call_details' => ['Specific Context or Challenge', 'Message'],
            'form_details' => ['Program Scope, Challenge or Quotation Requirements', 'Message'],
            'name_details' => ['details', 'message'],
            'footer_office' => ['Bahari Beach Kunduchi – Tegeta', '253 Silversand Rd, Bahari Beach 141222'],
        ];
        // The partner names go with their heading (the live list differs from the local one).
        if (DB::table('site_contents')->where('key', 'partners_title')->where('value', $changes['partners_title'][0])->exists()) {
            DB::table('site_contents')->where('key', 'partners')->update(['value' => '', 'updated_at' => now()]);
        }
        foreach ($changes as $key => [$old, $new]) {
            DB::table('site_contents')->where('key', $key)->where('value', $old)->update(['value' => $new, 'updated_at' => now()]);
        }

        // Words inside longer texts.
        $words = [
            'who_text' => ['international development banks and organisations', 'international organisations'],
            'seo_description' => ['governments, development banks, corporates and NGOs', 'governments, international organisations, corporates and NGOs'],
        ];
        foreach ($words as $key => [$old, $new]) {
            $value = DB::table('site_contents')->where('key', $key)->value('value');
            if (is_string($value) && str_contains($value, $old)) {
                DB::table('site_contents')->where('key', $key)->update(['value' => str_replace($old, $new, $value), 'updated_at' => now()]);
            }
        }

        // The chat is off for now; it can be switched on again under Live Chat.
        if (! DB::table('site_contents')->where('key', '_feedback:chat_off')->exists()) {
            DB::table('site_contents')->updateOrInsert(['key' => 'chat_mode'], ['value' => 'off', 'updated_at' => now()]);
            DB::table('site_contents')->insert(['key' => '_feedback:chat_off', 'value' => now()->toDateTimeString(), 'created_at' => now(), 'updated_at' => now()]);
        }
    }

    private function records(): void
    {
        // About us: "We are a strategy…", and the second paragraph starts with "We offer…".
        foreach (DB::table('abouts')->get(['id', 'description']) as $about) {
            $text = str_replace(
                ['<p>We are strategy and execution support firm', '<p>are strategy and execution support firm', 'Rather than short-term projects, we offer'],
                ['<p>We are a strategy and execution support firm', '<p>We are a strategy and execution support firm', 'We offer'],
                (string) $about->description,
            );
            if ($text !== $about->description) {
                DB::table('abouts')->where('id', $about->id)->update(['description' => $text, 'updated_at' => now()]);
            }
        }

        // No "15 years of experience".
        DB::table('who_we_are')->where('years_of_experience', 15)->update(['years_of_experience' => null, 'updated_at' => now()]);
        if (Schema::hasColumn('abouts', 'ex_years')) {
            DB::table('abouts')->whereIn('ex_years', [15, '15'])->update(['ex_years' => 0, 'updated_at' => now()]); // 0 hides the counter
        }

        // Key people: order and titles.
        foreach ([['Kaposo%Mwambuli', 'Managing Director and Co-founder'], ['Barthasar%Rwelengera', 'Operations Manager'], ['Jason Cardosi', 'Advisor'], ['Robert Aunger', 'Scientific Advisor']] as $order => [$name, $position]) {
            DB::table('teams')->where('name', 'like', $name)->update(['position' => $position, 'sort_order' => $order + 1, 'updated_at' => now()]);
        }

        // No numbered small headings on the service cards, no THINK / THINK–DO labels on the projects.
        DB::table('home_items')->where('type', 'offering')->whereIn('tag', ['01 · Adoption Architecture', '02 · Field Delivery', '03 · Momentum & Capacity'])->update(['tag' => null, 'updated_at' => now()]);
        DB::table('home_items')->where('type', 'project')->whereIn('tag', ['THINK–DO', 'THINK', 'EMBEDDED SUPPORT'])->update(['tag' => null, 'updated_at' => now()]);

        // This one is a World Bank report.
        DB::table('publications')->where('title', 'Global Scaling up Rural Sanitation Project')->where('organization', 'CLEAR Consortium & Partners')
            ->update(['organization' => 'World Bank', 'type' => 'Report', 'updated_at' => now()]);

        // Address.
        if ($id = DB::table('contacts')->orderBy('id')->value('id')) {
            DB::table('contacts')->where('id', $id)->where('physical_address', 'like', '%Silversand Road 209%')
                ->update(['physical_address' => '253 Silversand Rd, Bahari Beach 141222, Dar es Salaam, Tanzania', 'updated_at' => now()]);
        }

        // New partners, shown by name (no logo until permission is confirmed).
        $next = (int) DB::table('clients')->max('sort_order');
        foreach (['Unilever' => 'https://www.unilever.com/', 'World Bank' => 'https://www.worldbank.org/'] as $name => $url) {
            if (! DB::table('clients')->where('name', $name)->exists()) {
                DB::table('clients')->insert(['name' => $name, 'url' => $url, 'image' => null, 'status' => 'published', 'sort_order' => ++$next, 'created_at' => now(), 'updated_at' => now()]);
            }
        }
    }

    /** One workshop photo and one photo of Kaposo; crowds and places instead of the others. */
    private function photos(): void
    {
        $disk = Storage::disk('public');
        $copy = function (string $from, string $to) use ($disk): ?string {
            if (! $disk->exists($from)) {
                return null;
            }
            if (! $disk->exists($to)) {
                $disk->copy($from, $to);
                Photo::resize($to);
            }

            return $to;
        };

        // Hero: the two workshop photos are hidden; the crowd photos stay.
        DB::table('sliders')->whereIn('image', ['slider/slider_13.jpg', 'slider/slider_15.jpg'])->where('status', 'published')->update(['status' => 'draft', 'updated_at' => now()]);

        // Behind "Watch our story" and on the About page: a crowd and a village instead of Kaposo.
        if ($path = $copy('slider/slider_18.jpg', 'about/who-crowd.jpg')) {
            DB::table('who_we_are')->where('image_path', 'about/about.jpg')->update(['image_path' => $path, 'updated_at' => now()]);
        }
        if ($path = $copy('home/project-8.png', 'about/about-village.png')) {
            DB::table('abouts')->where('image', 'about/about.jpg')->update(['image' => $path, 'updated_at' => now()]);
        }

        // Workshop photos taken off service and project cards (new photos can be added in the admin).
        DB::table('home_items')->whereIn('image', ['home/offering-1.jpg', 'home/offering-2.jpg', 'home/offering-3.jpg', 'home/project-2.jpg', 'home/project-9.jpg', 'home/project-10.jpg', 'home/project-12.jpg'])
            ->update(['image' => null, 'updated_at' => now()]);
    }

    public function down(): void
    {
        // Content changes are not undone automatically.
    }
};
