<?php

namespace Tests\Feature;

use App\Models\CoreValue;
use App\Models\HomeItem;
use App\Models\Project;
use App\Models\Publication;
use App\Models\SiteContent;
use App\Support\ContentSnapshot;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SeederTest extends TestCase
{
    use DatabaseTransactions;

    private function emptyEverything(): void
    {
        foreach (['site_contents', 'gallery_photos', 'ceo_messages', ...array_keys(ContentSnapshot::TABLES)] as $table) {
            DB::table($table)->delete();
        }
        app()->forgetInstance('site-content.values');
    }

    public function test_an_empty_database_becomes_equal_to_the_snapshot(): void
    {
        Storage::fake('public');
        $this->emptyEverything();
        $this->seed(DatabaseSeeder::class);

        $now = ContentSnapshot::take();
        $snapshot = ContentSnapshot::read();
        foreach (array_keys(ContentSnapshot::TABLES) as $table) {
            $this->assertEquals($snapshot[$table], json_decode(json_encode($now[$table]), true), $table);
        }
        $this->assertSame(array_keys(SiteContent::fields()) === [] ? 0 : count(SiteContent::fields()), count($now['texts']));

        foreach (['/', '/projects', '/services', '/publications', '/news-and-updates', '/vacancies', '/about-us', '/contact-us', '/search?q=clear'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_the_website_shows_only_what_is_in_the_database(): void
    {
        $snapshot = ContentSnapshot::read();
        $this->emptyEverything();
        \App\Models\About::create(['title' => 'Only About', 'description' => '-', 'image' => 'x', 'image2' => 'x', 'ex_years' => 1, 'logo' => 'x']);

        $home = $this->get('/')->assertOk();
        $archive = $this->get('/projects')->assertOk();
        foreach ($snapshot['home_items'] as $item) {
            $home->assertDontSee($item['summary']);
        }
        $home->assertDontSee('class="ckm-metric"', false)->assertDontSee('class="ckm-card ckm-project"', false);
        foreach ($snapshot['projects'] as $project) {
            $archive->assertDontSee($project['title']);
        }
        $home->assertDontSee($snapshot['contacts'][0]['phone'])->assertDontSee($snapshot['contacts'][0]['email']);
    }

    public function test_seeding_again_keeps_every_admin_change(): void
    {
        $this->seed(DatabaseSeeder::class);
        SiteContent::put(['hero_title' => 'My headline', 'impact_label' => '']);
        HomeItem::ofType('project')->first()->update(['title' => 'Renamed', 'metric' => '9 Core']);
        HomeItem::where('type', 'principle')->delete();
        CoreValue::query()->delete();
        Publication::query()->update(['summary' => null]);
        Project::first()->delete();
        $before = [SiteContent::count(), HomeItem::count(), CoreValue::count(), Project::count()];

        $this->seed(DatabaseSeeder::class);

        $this->assertSame('My headline', SiteContent::text('hero_title'));
        $this->assertSame('', SiteContent::text('impact_label'));
        $this->assertSame('9 Core', HomeItem::where('title', 'Renamed')->value('metric'));
        $this->assertSame($before, [SiteContent::count(), HomeItem::count(), CoreValue::count(), Project::count()]);
        $this->assertSame(0, Publication::whereNotNull('summary')->count());
    }

    public function test_a_live_site_gains_only_the_new_texts(): void
    {
        SiteContent::where('key', 'like', '\_seeded:%')->orWhereIn('key', ['archive_title', 'chat_title'])->delete();
        $before = array_diff_key(ContentSnapshot::take(false), ['texts' => 1]);
        $this->seed(DatabaseSeeder::class);

        $this->assertEquals($before, array_diff_key(ContentSnapshot::take(false), ['texts' => 1]));
        $this->assertTrue(SiteContent::where('key', 'archive_title')->exists());
    }

    public function test_import_replaces_edits_after_saving_a_backup(): void
    {
        File::shouldReceive('ensureDirectoryExists')->once();
        File::shouldReceive('put')->once()->withArgs(fn ($path, $json) => str_contains($json, 'Edited live'));
        $snapshot = ContentSnapshot::read();
        $project = $snapshot['projects'][0];
        Project::where('slug', $project['slug'])->update(['amount_funded' => 'Edited live']);
        $email = DB::table('teams')->pluck('email', 'id')->all();
        SiteContent::put(['hero_title' => 'Edited live']);

        $this->artisan('content:import', ['--force' => true])->assertSuccessful();

        $this->assertSame($project['amount_funded'], Project::where('slug', $project['slug'])->value('amount_funded'));
        $this->assertSame($snapshot['texts']['hero_title'], SiteContent::text('hero_title'));
        $this->assertSame($email, DB::table('teams')->pluck('email', 'id')->all());
        $this->assertSame(count($snapshot['projects']), Project::where('status', 'published')->count());
    }

    public function test_the_snapshot_has_only_public_content(): void
    {
        $snapshot = ContentSnapshot::read();
        $this->assertSame(['texts', ...array_keys(ContentSnapshot::TABLES)], array_keys($snapshot));
        foreach ($snapshot['teams'] as $member) {
            $this->assertArrayNotHasKey('email', $member);
        }
        foreach (array_keys(ContentSnapshot::TABLES) as $table) {
            foreach ($snapshot[$table] as $row) {
                $this->assertNotSame('draft', $row['status'] ?? 'published');
            }
        }
    }
}
