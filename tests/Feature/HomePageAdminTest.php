<?php

namespace Tests\Feature;

use App\Livewire\Admin\ContentItems;
use App\Livewire\Admin\ScreenTexts;
use App\Models\Client;
use App\Models\HomeItem;
use App\Models\SiteContent;
use App\Models\User;
use App\Support\ContentSnapshot;
use App\Support\AdminContent;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class HomePageAdminTest extends TestCase
{
    use DatabaseTransactions;

    private function admin(): void
    {
        $this->actingAs((new User)->forceFill(['id' => 999999, 'name' => 'Admin', 'email' => 'admin@example.org'])->setRelation('role', \App\Models\Role::administrator()));
    }

    public function test_every_item_and_its_photo_can_be_changed_and_appears_on_the_home_page(): void
    {
        Storage::fake('public');
        $this->admin();
        SiteContent::put(['testimonials_photos' => '1', 'logos_style' => 'logos']);

        foreach (array_diff_key(AdminContent::types(), array_flip(['projects', 'services', 'blogs', 'vacancies', 'team', 'core-values', 'focus-areas', 'gallery', 'ceo-message', 'related-links'])) as $type => [$heading, $model, $fields]) {
            $fixed = array_intersect_key(AdminContent::fixed($type), ['type' => 1]);
            $item = $model::where($fixed)->whereIn('status', ['published', 'active'])->first();
            $screen = Livewire::test(ContentItems::class, ['type' => $type])->call('edit', $item->id);
            $expected = [];
            foreach ($fields as $key => [, $input]) {
                $value = match ($input) {
                    'select' => array_key_first(AdminContent::choices($type, $key)),
                    'url' => "https://example.org/$type-$key",
                    default => substr("New $type $key", 0, 18),
                };
                $screen->set("form.$key", $value);
                $expected[$key] = $value;
            }
            $screen->set('photo', UploadedFile::fake()->image('new.jpg', 900, 600))->call('save')->assertHasNoErrors();

            $item->refresh();
            $this->assertStringStartsWith('home/', $item->image, $type);
            Storage::disk('public')->assertExists($item->image);

            $page = $this->get('/')->assertOk()->assertSee(pathinfo($item->image, PATHINFO_FILENAME));
            $hidden = ['slider' => ['title'], 'publication' => ['keywords'], 'testimony' => ['context']][$type] ?? [];
            foreach (array_diff_key($expected, array_flip([...$hidden, 'icon', 'impact', 'location', 'period', 'challenge', 'approach', 'results', 'details'])) as $key => $value) {
                if ($type === 'project' && $key === 'category') {
                    $value = 'data-category="'.e($value).'"';
                    $page->assertSee($value, false);
                    continue;
                }
                $page->assertSee($value);
            }
            if ($type === 'project') {
                $detail = $this->get(route('project.highlight', $item->slug))->assertOk();
                foreach (array_diff_key($expected, array_flip(['tag', 'cta_label', 'note', 'icon'])) as $value) {
                    $detail->assertSee($value);
                }
            }
        }
    }

    public function test_every_stored_column_of_the_home_items_has_a_form_field(): void
    {
        $fields = [];
        foreach (['principle', 'offering', 'project'] as $type) {
            $fields = [...$fields, ...array_keys(AdminContent::types()[$type][2])];
        }
        $rest = ['id', 'type', 'slug', 'image', 'sort_order', 'status', 'created_at', 'updated_at'];
        $this->assertSame([], array_values(array_diff(Schema::getColumnListing('home_items'), $fields, $rest)));
    }

    public function test_every_current_item_can_be_saved_without_changes(): void
    {
        Storage::fake('public');
        $this->admin();
        foreach (AdminContent::types() as $type => [, $model]) {
            foreach ($model::where(array_intersect_key(AdminContent::fixed($type), ['type' => 1]))->get() as $item) {
                $before = collect($item->getAttributes())->except(['updated_at', 'status', 'description', 'summary', 'message', 'keywords', 'details'])->map(fn ($value) => (string) $value)->all();
                Livewire::test(ContentItems::class, ['type' => $type])->call('edit', $item->id)->call('save')->assertHasNoErrors();
                $after = collect($item->refresh()->getAttributes())->except(['updated_at', 'status', 'description', 'summary', 'message', 'keywords', 'details'])->map(fn ($value) => (string) $value)->all();
                $this->assertSame($before, $after, "$type {$item->id}");
            }
        }
    }

    public function test_new_items_need_a_photo_where_the_page_needs_one(): void
    {
        Storage::fake('public');
        $this->admin();
        Livewire::test(ContentItems::class, ['type' => 'offering'])->call('create')->set('form.title', 'New offer')->set('form.summary', 'Text')->call('save')->assertHasNoErrors();
        $screen = Livewire::test(ContentItems::class, ['type' => 'gallery'])->call('create')->call('save')->assertHasErrors('photo');
        // Partners may have no logo: their name is shown instead.
        $screen = Livewire::test(ContentItems::class, ['type' => 'client'])->call('create')->set('form.name', 'New Partner')
            ->set('form.url', 'javascript:alert(1)')->call('save')->assertHasErrors('form.url');
        $screen->set('form.url', '')->call('save')->assertHasNoErrors();
        $this->get('/')->assertSee('<span class="ckm-logo-name">New Partner</span>', false);
        SiteContent::put(['logos_style' => 'logos']);
        Livewire::test(ContentItems::class, ['type' => 'client'])->call('create')->set('form.name', 'Logo Partner')->set('photo', UploadedFile::fake()->image('l.png', 300, 200))->call('save')->assertHasNoErrors();
        $this->get('/')->assertSee('alt="Logo Partner"', false);
    }

    public function test_items_can_be_reordered_and_hidden(): void
    {
        Storage::fake('public');
        $this->admin();
        $items = HomeItem::ofType('project')->published()->get();
        Livewire::test(ContentItems::class, ['type' => 'project'])->call('move', $items[1]->id, -1);
        $this->assertSame([$items[1]->id, $items[0]->id], HomeItem::ofType('project')->take(2)->pluck('id')->all());

        Livewire::test(ContentItems::class, ['type' => 'project'])->call('edit', $items[2]->id)->set('form.status', 'draft')->call('save');
        $this->get('/')->assertDontSee($items[2]->summary);
    }

    public function test_a_screen_cannot_touch_items_of_another_type(): void
    {
        $this->admin();
        $offering = HomeItem::ofType('offering')->first();
        $this->expectException(\Illuminate\Database\Eloquent\ModelNotFoundException::class);
        Livewire::test(ContentItems::class, ['type' => 'project'])->call('delete', $offering->id);
    }

    public function test_a_photo_used_elsewhere_is_kept(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('home/shared.jpg', 'x');
        $this->admin();
        [$one, $two] = HomeItem::ofType('project')->take(2)->get();
        HomeItem::whereKey([$one->id, $two->id])->update(['image' => 'home/shared.jpg']);
        Livewire::test(ContentItems::class, ['type' => 'project'])->call('delete', $one->id);
        Storage::disk('public')->assertExists('home/shared.jpg');
        Livewire::test(ContentItems::class, ['type' => 'project'])->call('delete', $two->id);
        Storage::disk('public')->assertMissing('home/shared.jpg');
    }

    public function test_edit_links_show_only_to_signed_in_admins(): void
    {
        $this->get('/')->assertDontSee('ckm-edit"', false)->assertDontSee('/admin/content', false);
        $this->admin();
        $project = HomeItem::ofType('project')->published()->first();
        $this->get('/')->assertSee('/admin/content/project?edit='.$project->id, false);
        $this->get('/admin/content/project?edit='.$project->id)->assertOk()->assertSee('role="dialog"', false)->assertSee('wire:submit="save"', false);
    }

    private function screenUrl(string $screen): string
    {
        return isset(AdminContent::types()[$screen]) ? route('admin.content', $screen) : route('admin.'.$screen);
    }

    public function test_each_menu_screen_holds_its_own_texts(): void
    {
        $this->get('/admin/settings')->assertRedirect('/admin/login');
        $this->admin();
        SiteContent::put(['chat_mode' => 'own']);
        $menu = $this->get('/admin/dashboard')->getContent();
        foreach (config('clearkamo.content') as $screen => $groups) {
            $url = $this->screenUrl($screen);
            $this->assertStringContainsString('href="'.(str_contains($menu, 'href="'.$url.'"') ? $url : parse_url($url, PHP_URL_PATH)).'"', $menu, "$screen is not in the menu");
            if ($screen === 'social-media') {
                // Its own screen: one row per platform instead of text groups.
                $this->get($url)->assertOk()->assertSee('Snapchat');

                continue;
            }
            $page = $this->get($url)->assertOk();
            foreach ($groups as $group => $fields) {
                $page->assertSee($group);
                $dialog = Livewire::test(ScreenTexts::class, ['screen' => $screen])->assertDontSee('role="dialog"', false)->call('edit', $group)->assertSee('role="dialog"', false);
                foreach ($fields as $key => [, $type]) {
                    $dialog->assertSee($type === 'image' ? 'id="p-uploads.'.$key.'"' : 'id="f-'.$key.'"', false);
                }
                $dialog->call('cancel')->assertDontSee('role="dialog"', false);
            }
            // Saving a screen without changes works and changes nothing.
            $before = SiteContent::values();
            Livewire::test(ScreenTexts::class, ['screen' => $screen])->call('save')->assertHasNoErrors();
            $this->assertEquals($before, SiteContent::values(), $screen);
        }
    }

    public function test_a_screen_cannot_change_the_texts_of_another_screen(): void
    {
        $this->admin();
        Livewire::test(ScreenTexts::class, ['screen' => 'gallery'])->set('values.hero_title', 'Hacked')->call('save');
        $this->assertNotSame('Hacked', SiteContent::text('hero_title'));
        Livewire::test(ScreenTexts::class, ['screen' => 'nothing'])->assertStatus(404);
    }

    public function test_every_website_part_links_to_its_menu_screens(): void
    {
        $this->admin();
        foreach (['hero', 'logos', 'who', 'services', 'projects', 'gallery', 'resources', 'testimonials', 'news', 'contact', 'footer'] as $part) {
            foreach (AdminContent::screens($part) as $url) {
                $this->get($url)->assertOk();
            }
        }
        foreach (['sliders' => 'slider', 'client' => 'client', 'testimony' => 'testimony', 'publications' => 'publication'] as $old => $type) {
            $this->get("/admin/$old")->assertRedirect("/admin/content/$type");
        }
    }

    public function test_focus_areas_team_message_and_who_we_are_menus_update_the_website(): void
    {
        \App\Models\FocusArea::where('status', 'published')->first()->update(['title' => 'Unique focus', 'details' => 'Unique focus detail']);
        \App\Models\Team::where('status', 'published')->first()->forceFill(['position' => 'Unique position'])->save();
        \App\Models\CeoMessage::query()->delete();
        \App\Models\CeoMessage::create(['team_id' => \App\Models\Team::value('id'), 'message' => 'Unique message', 'is_active' => true, 'scroll_trigger_percent' => 30]);
        \App\Models\WhoWeAre::first()->update(['market_position_description' => 'Unique market', 'purpose_description' => 'Unique <b>purpose</b>']);
        \App\Models\Contact::first()->update(['extra_1' => 'Unique extra line']);
        $texts = ['Unique focus', 'Unique focus detail', 'Unique position', 'Unique message', 'Unique market', 'Unique <b>purpose</b>'];
        $page = $this->get('/about-us')->assertOk();
        foreach ($texts as $text) {
            $page->assertSee($text);
        }
        $this->get('/contact-us')->assertSee('Unique extra line')->assertSee('https://www.google.com/maps/embed', false);
        $this->get('/')->assertSee(SiteContent::text('who_more'));

        SiteContent::put(['show_focus' => false, 'show_team' => false, 'show_ceo' => false, 'show_values' => false, 'show_map' => false]);
        $this->get('/about-us')->assertDontSee('Unique focus')->assertDontSee('Unique position')->assertDontSee('Unique message')->assertDontSee(SiteContent::text('values_eyebrow'));
        $this->get('/contact-us')->assertDontSee('maps/embed', false);
        \App\Models\Contact::first()->update(['map' => '<script>alert(1)</script>']);
        SiteContent::put(['show_map' => true]);
        $this->get('/contact-us')->assertDontSee('alert(1)', false);
    }

    public function test_replacing_a_photo_never_overwrites_another_one(): void
    {
        Storage::fake('public');
        $this->admin();
        [$one, $two] = \App\Models\Project::take(2)->get();
        Storage::disk('public')->put($two->image, 'belongs to two');
        Livewire::test(ContentItems::class, ['type' => 'projects'])->call('edit', $one->id)
            ->set('photo', UploadedFile::fake()->image('a.jpg', 300, 200))->call('save')->assertHasNoErrors();
        $this->assertSame('belongs to two', Storage::disk('public')->get($two->image));
        $this->assertNotSame($two->image, $one->refresh()->image);
    }

    public function test_every_page_list_can_be_created_hidden_and_deleted(): void
    {
        Storage::fake('public');
        $this->admin();
        $pages = ['projects' => '/projects', 'services' => '/services', 'blogs' => '/news-and-updates', 'vacancies' => '/vacancies', 'team' => '/about-us', 'core-values' => '/about-us', 'focus-areas' => '/about-us', 'gallery' => '/', 'ceo-message' => '/about-us', 'publication' => '/publications', 'related-links' => '/'];
        SiteContent::put(['archive_per_page' => '100', 'service_per_page' => '100', 'pub_per_page' => '100']);
        foreach ($pages as $type => $url) {
            [, $model, $fields, $photo] = AdminContent::types()[$type];
            $screen = Livewire::test(ContentItems::class, ['type' => $type])->call('create');
            foreach ($fields as $key => [, $input]) {
                $screen->set("form.$key", match ($input) {
                    'select' => array_key_first(AdminContent::choices($type, $key)),
                    'url', 'link' => 'https://example.org/x', 'email' => 'a@example.org', 'date' => '2030-05-06', 'number' => 3, 'check' => true,
                    'rich' => "<p>Fresh $type $key</p>", default => $key === 'year' ? '2030' : "Fresh $type $key",
                });
            }
            if ($photo) {
                $screen->call('save')->assertHasErrors('photo')->set('photo', UploadedFile::fake()->image('n.jpg', 500, 400));
            }
            $screen->call('save')->assertHasNoErrors();
            $item = $model::latest('id')->first();
            $text = 'Fresh '.$type.' '.array_key_first(array_filter($fields, fn ($field) => in_array($field[1], ['text', 'textarea'])));
            $this->get($url)->assertOk()->assertSee($text);
            if (filled($item->getAttribute('slug'))) {
                $detail = ['projects' => '/project-details/', 'services' => '/service/details/', 'blogs' => '/news-and-updates/details/', 'vacancies' => '/vacancy/details/', 'team' => '/team-details/'][$type] ?? null;
                if ($detail) {
                    $this->get($detail.$item->slug)->assertOk()->assertSee("Fresh $type description");
                }
            }
            $screen->call('edit', $item->id)->set($type === 'ceo-message' ? 'form.is_active' : 'form.status', $type === 'ceo-message' ? false : 'draft')->call('save')->assertHasNoErrors();
            $this->get($url)->assertDontSee($text);
            $screen->call('delete', $item->id);
            $this->assertNull($model::find($item->id));
        }
    }

    public function test_every_menu_link_opens_and_old_addresses_still_work(): void
    {
        $this->admin();
        foreach (AdminContent::menu() as $links) {
            foreach ($links as $label => [$url, $icon]) {
                $this->get($url)->assertOk()->assertSee('aria-current="page"', false);
                $this->assertStringContainsString("'$icon' => '<", file_get_contents(resource_path('views/components/admin-icon.blade.php')), $label);
            }
        }
        foreach (['projects' => 'projects', 'blog-posts' => 'blogs', 'ceo-message' => 'ceo-message', 'gallery' => 'gallery'] as $old => $type) {
            $this->get("/admin/$old")->assertRedirect("/admin/content/$type");
        }
        foreach (array_keys(AdminContent::types()) as $type) {
            $this->assertTrue(collect(AdminContent::menu())->collapse()->contains(fn ($link) => $link[0] === route('admin.content', $type)), $type);
        }
        $this->get('/admin/content/nothing')->assertNotFound();
    }

    public function test_logo_and_who_we_are_photos_can_be_changed(): void
    {
        Storage::fake('public');
        $this->admin();
        Livewire::test(\App\Livewire\WhoWeAre\BackendWhoWeAre::class)->set('secondary_image', UploadedFile::fake()->image('s.jpg', 900, 600))->set('years_of_experience', 33)->call('store')->assertHasNoErrors();
        Livewire::test(\App\Livewire\About\Abouts::class)->set('logo', UploadedFile::fake()->image('logo.png', 300, 100))->call('store')->assertHasNoErrors();
        $this->get('/')->assertSee('<strong>33</strong>', false)
            ->assertSee(pathinfo(\App\Models\WhoWeAre::first()->secondary_image_path, PATHINFO_FILENAME))
            ->assertSee(pathinfo(\App\Models\About::first()->logo, PATHINFO_FILENAME));
    }

    public function test_every_form_is_a_dialog_that_opens_closes_and_saves(): void
    {
        $this->admin();
        foreach ([\App\Livewire\Contact\BackendContacts::class => ['phone', 'update'], \App\Livewire\About\Abouts::class => ['title', 'store'], \App\Livewire\WhoWeAre\BackendWhoWeAre::class => ['years_of_experience', 'store']] as $class => [$field, $save]) {
            $screen = Livewire::test($class)->assertDontSee('<form', false)->call('openDialog')->assertSee('role="dialog"', false);
            $before = $screen->get($field);
            $screen->set($field, '77')->call('cancel')->assertDontSee('role="dialog"', false)->assertSet($field, $before);
            $value = ['title' => 'New title', 'phone' => '+255700000000', 'years_of_experience' => '78'][$field];
            $screen->call('openDialog')->set($field, $value)->call($save)->assertHasNoErrors()->assertSet('open', false)->assertDispatched('toast');
            $this->assertEquals($value, Livewire::test($class)->get($field));
        }
        Livewire::test(\App\Livewire\Admin\Dashboard::class)->call('openDialog')->assertSee('role="dialog"', false)->set('pick.from', '')->call('applyDates')->assertHasErrors('pick.from')->set('pick.from', '2026-01-01')->call('applyDates')->assertSet('open', false)->assertSet('dateFrom', '2026-01-01');
        Livewire::test(\App\Livewire\Admin\MaintenanceMode::class)->call('editGlobal')->assertSee('role="dialog"', false)->set('globalMessage', 'Back soon')->call('saveGlobalMessage')->assertSet('editingGlobal', false)->assertSee('Back soon');

        $inquiry = \App\Models\BusinessInquiry::create(['full_name' => 'Dialog Person', 'email' => 'd@example.org', 'company_name' => 'Org', 'business_summary' => 'Unique message', 'status' => 'new']);
        Livewire::test(\App\Livewire\Admin\BusinessInquiries::class)->assertDontSee('Unique message')->call('viewInquiry', $inquiry->id)->assertSee('Unique message')->call('markReviewed', $inquiry->id)->assertDontSee('Unique message');
        $this->assertSame('reviewed', $inquiry->refresh()->status);
    }

    public function test_the_password_dialog_changes_the_password(): void
    {
        $user = User::factory()->create(['password' => \Illuminate\Support\Facades\Hash::make('old-password-1')]);
        $this->actingAs($user);
        $screen = Livewire::test(\App\Livewire\Admin\ChangePassword::class)->call('openDialog');
        $screen->set('current_password', 'wrong')->set('password', 'new-password-2')->set('password_confirmation', 'new-password-2')->call('updatePassword')->assertHasErrors('current_password')->assertSet('open', true);
        $screen->set('current_password', 'old-password-1')->call('updatePassword')->assertHasNoErrors()->assertSet('open', false)->assertSet('password', '');
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('new-password-2', $user->refresh()->password));
    }

    public function test_related_links_are_managed_by_the_admin_and_shown_in_the_footer(): void
    {
        \App\Models\RelatedLink::query()->delete();
        SiteContent::put(['related_title' => 'Useful places', 'show_related' => true]);
        $this->get('/')->assertDontSee('Useful places');

        $this->admin();
        foreach (['javascript:alert(1)', '//evil.example', 'example.org', 'data:text/html,x'] as $bad) {
            Livewire::test(ContentItems::class, ['type' => 'related-links'])->call('create')->set('form.title', 'Bad')->set('form.url', $bad)->call('save')->assertHasErrors('form.url');
        }
        Livewire::test(ContentItems::class, ['type' => 'related-links'])->call('create')->set('form.title', 'Ministry <b>X</b>')->set('form.url', 'https://example.org/x?a=1&b=2')->call('save')->assertHasNoErrors()
            ->call('create')->set('form.title', 'Our work')->set('form.url', '/projects')->call('save')->assertHasNoErrors();
        auth()->logout();
        foreach (['/', '/contact-us', '/projects'] as $url) {
            $this->get($url)->assertSee('Useful places')->assertSee('Ministry <b>X</b>')->assertDontSee('Ministry <b>X</b>', false)
                ->assertSee('href="https://example.org/x?a=1&amp;b=2"', false)->assertSee('href="/projects"', false)->assertSee('Our work');
        }
        SiteContent::put(['show_related' => false]);
        $this->get('/')->assertDontSee('Useful places');
    }
}
