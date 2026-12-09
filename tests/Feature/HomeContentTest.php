<?php

namespace Tests\Feature;

use App\Livewire\Admin\ScreenTexts;
use App\Livewire\Admin\ContentItems;
use App\Models\HomeItem;
use App\Models\Publication;
use App\Models\SiteContent;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class HomeContentTest extends TestCase
{
    use DatabaseTransactions;

    private function admin(): void
    {
        $this->actingAs((new User)->forceFill(['id' => 999999, 'name' => 'Admin', 'email' => 'admin@example.org'])->setRelation('role', \App\Models\Role::administrator()));
    }

    public function test_guests_cannot_use_the_admin_screens(): void
    {
        $this->get('/admin/settings')->assertRedirect('/admin/login');
        $this->get('/admin/content/project')->assertRedirect('/admin/login');
        Livewire::test(ScreenTexts::class)->assertStatus(401);
        Livewire::test(ContentItems::class, ['type' => 'project'])->assertStatus(401);
    }

    public function test_saved_text_appears_on_the_website_and_is_escaped(): void
    {
        $this->admin();
        Livewire::test(ScreenTexts::class)
            ->set('values.projects_title', 'Our Work')
            ->call('save')->assertHasNoErrors();
        Livewire::test(ScreenTexts::class, ['screen' => 'slider'])
            ->set('values.hero_title', 'Edited <b>headline</b>')
            ->call('save')->assertHasNoErrors();

        $this->get('/')->assertOk()->assertSee('Edited <b>headline</b>')->assertDontSee('Edited <b>headline</b>', false)->assertSee('Our Work');
    }

    public function test_sections_can_be_switched_off(): void
    {
        SiteContent::put(['show_news' => false, 'news_title' => 'Unique news heading']);
        $this->get('/')->assertDontSee('Unique news heading');
    }

    public function test_a_project_can_be_added_edited_and_deleted_with_a_photo(): void
    {
        Storage::fake('public');
        $this->admin();
        $screen = Livewire::test(ContentItems::class, ['type' => 'project'])->call('create')
            ->set('form.title', 'Test Project XYZ')->set('form.summary', 'Summary text')
            ->set('form.category', SiteContent::lines('project_filters')[0])
            ->set('photo', UploadedFile::fake()->image('p.jpg', 900, 600))
            ->call('save')->assertHasNoErrors();

        $item = HomeItem::where('title', 'Test Project XYZ')->sole();
        Storage::disk('public')->assertExists($item->image);
        $this->get('/')->assertSee('Test Project XYZ');

        $screen->call('edit', $item->id)->set('form.status', 'draft')->call('save')->assertHasNoErrors();
        $this->get('/')->assertDontSee('Test Project XYZ');

        $screen->call('delete', $item->id);
        $this->assertNull(HomeItem::find($item->id));
        Storage::disk('public')->assertMissing($item->image);
    }

    public function test_uploads_must_be_photos(): void
    {
        $this->admin();
        Livewire::test(ContentItems::class, ['type' => 'project'])->call('create')
            ->set('form.title', 'T')->set('form.summary', 'S')
            ->set('photo', UploadedFile::fake()->create('x.php', 5, 'text/x-php'))
            ->call('save')->assertHasErrors('photo');
    }

    public function test_publication_details_come_from_the_database(): void
    {
        $publication = Publication::where('status', 'published')->first();
        $publication->forceFill(['organization' => 'Unique Org 123'])->saveQuietly();
        $this->get('/')->assertSee('Unique Org 123');
    }

    public function test_every_website_text_is_editable_and_used(): void
    {
        // Each field must be read somewhere outside the schema itself.
        $code = '';
        foreach ([resource_path('views'), app_path()] as $folder) {
            foreach (\Illuminate\Support\Facades\File::allFiles($folder) as $file) {
                $code .= $file->getContents();
            }
        }
        foreach (array_keys(SiteContent::fields()) as $key) {
            $this->assertTrue(str_contains($code, "'$key'"), "$key is not used");
        }
        // And every text asked for must exist in the schema.
        preg_match_all("/(?:@txt|SiteContent::(?:text|lines|pairs|enabled|choices)|\\\$text|\\\$lines)\('([a-z_0-9]+)'/", $code, $found);
        $this->assertSame([], array_values(array_diff(array_unique($found[1]), array_keys(SiteContent::fields()), ['key'])));
    }

    public function test_inner_pages_use_the_saved_text(): void
    {
        SiteContent::put(['show_project_filters' => '1']);
        foreach ([
            '/projects' => ['archive_title', 'archive_button'], '/services' => ['service_page_title', 'service_button'],
            '/publications' => ['pub_title'], '/news-and-updates' => ['news_page_title', 'read_more'], '/vacancies' => ['vacancy_title', 'vacancy_empty'],
            '/about-us' => ['about_title', 'values_eyebrow'], '/business-inquiry' => ['biz_title', 'biz_submit'], '/search' => ['search_title'],
            '/contact-us' => ['address_label', 'form_submit', 'footer_archive'], '/' => ['filter_all', 'impact_label', 'call_submit'],
        ] as $url => $keys) {
            foreach ($keys as $key) {
                SiteContent::put([$key => "Edited $key <i>"]);
            }
            $page = $this->get($url)->assertOk();
            foreach ($keys as $key) {
                $page->assertSee("Edited $key <i>")->assertDontSee("Edited $key <i>", false);
            }
        }
    }

    public function test_required_texts_cannot_be_emptied(): void
    {
        $this->admin();
        Livewire::test(ScreenTexts::class, ['screen' => 'projects'])->set('values.archive_title', ' ')->call('save')->assertHasErrors('values.archive_title');
    }

    public function test_page_banner_and_share_picture_can_be_uploaded_and_removed(): void
    {
        Storage::fake('public');
        $this->admin();
        $screen = Livewire::test(ScreenTexts::class)
            ->set('values.share_image', '../../.env')
            ->set('uploads.page_banner', UploadedFile::fake()->image('b.jpg', 1800, 600))
            ->call('save')->assertHasNoErrors();
        $path = SiteContent::text('page_banner');
        Storage::disk('public')->assertExists($path);
        $this->assertSame('', SiteContent::text('share_image'));
        $this->get('/projects')->assertSee('--page-banner', false);

        $screen->set('uploads.share_image', UploadedFile::fake()->image('s.png', 1200, 630))->call('save')->assertHasNoErrors();
        $this->get('/')->assertSee('og:image" content="'.asset('storage/'.SiteContent::text('share_image')), false);

        $screen->set('removed.page_banner', true)->call('save');
        $this->assertSame('', SiteContent::text('page_banner'));
        Storage::disk('public')->assertMissing($path);
        $screen->set('uploads.page_banner', UploadedFile::fake()->create('x.php', 5, 'text/x-php'))->call('save')->assertHasErrors('uploads.page_banner');
    }

    public function test_archive_project_categories_come_from_the_admin(): void
    {
        $this->admin();
        SiteContent::put(['project_categories' => "Brand New Category\nOther"]);
        Livewire::test(ContentItems::class, ['type' => 'projects'])->call('create')->assertSee('Brand New Category')->assertSee(\App\Models\Project::value('category'));
    }

    public function test_archive_project_can_be_edited(): void
    {
        $this->admin();
        $project = \App\Models\Project::where('status', 'published')->first();
        Livewire::test(ContentItems::class, ['type' => 'projects'])->call('edit', $project->id)
            ->set('form.title', 'Renamed Archive Project')->set('form.amount_funded', 'USD 123,456')->set('form.start_date', '2019-01-01')->set('form.end_date', '2021-01-01')
            ->set('form.description', '<p>A new long description</p>')->call('save')->assertHasNoErrors();
        $this->get('/project-details/renamed-archive-project')->assertOk()->assertSee('USD 123,456')->assertSee('2019–2021')->assertSee('A new long description');
    }

    public function test_project_note_and_link_can_be_set_per_project(): void
    {
        HomeItem::ofType('project')->published()->first()->update(['note' => 'Unique note 1', 'cta_label' => 'Unique link 1']);
        $this->get('/')->assertSee('Unique note 1')->assertSee('Unique link 1')->assertSee(SiteContent::text('project_note'));
    }

    public function test_numbers_messages_dates_and_error_page_come_from_the_admin(): void
    {
        SiteContent::put(['projects_number' => 'No. 77', 'archive_per_page' => '1', 'msg_required' => 'Fill :attribute!', 'name_full_name' => 'jina', 'notfound_title' => 'Lost page', 'aria_menu' => 'Menyu']);
        $this->get('/')->assertSee('No. 77')->assertSee('aria-label="Menyu"', false);
        $this->assertSame(1, substr_count($this->get('/projects')->getContent(), 'class="ckm-card ckm-project"'));
        $this->get('/nothing-here')->assertNotFound()->assertSee('Lost page');
        Livewire::test(\App\Livewire\Frontend\InquiryForm::class)->call('submit')->assertSee('Fill jina!');

        $this->admin();
        Livewire::test(ScreenTexts::class, ['screen' => 'blogs'])->set('values.news_per_page', '0')->call('save')->assertHasErrors('values.news_per_page');
        $post = \App\Models\Blog::where('status', 'published')->latest('id')->first();
        Livewire::test(ContentItems::class, ['type' => 'blogs'])->call('edit', $post->id)->set('form.published_on', '2001-02-03')->call('save')->assertHasNoErrors();
        $this->get('/news-and-updates/details/'.$post->slug)->assertSee('03 February, 2001');
    }
}
