<?php

namespace Tests\Feature;

use App\Livewire\Admin\ScreenTexts;
use App\Livewire\Frontend\SearchBox;
use App\Models\GalleryPhoto;
use App\Models\HomeItem;
use App\Models\Project;
use App\Models\SearchQuery;
use App\Models\SiteContent;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;
use Tests\TestCase;

class ProjectSearchTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        RateLimiter::clear('search-box:127.0.0.1');
    }

    public function test_the_admin_chooses_how_partner_logos_appear(): void
    {
        $this->actingAs((new User)->forceFill(['id' => 999999, 'name' => 'Admin', 'email' => 'admin@example.org'])->setRelation('role', \App\Models\Role::administrator()));
        SiteContent::put(['logos_layout' => 'grid']);
        $this->get('/')->assertDontSee('class="ckm-marquee"', false);
        $screen = Livewire::test(ScreenTexts::class, ['screen' => 'client'])->call('edit', 'Partner logos on the home page')->assertSee('One line, moving slowly from right to left');
        $screen->set('values.logos_layout', 'circle')->call('save')->assertHasErrors('values.logos_layout');
        $screen->set('values.logos_layout', 'slide')->set('values.logos_speed', '25')->call('save')->assertHasNoErrors();
        $this->get('/')->assertSee('class="ckm-marquee"', false)->assertSee('--marquee-time: 25s', false)->assertSee(SiteContent::text('logos_pause'));
        SiteContent::put(['logos_layout' => 'grid']);
        $this->get('/')->assertDontSee('class="ckm-marquee"', false);
    }

    public function test_every_project_card_opens_its_own_page(): void
    {
        $home = $this->get('/');
        foreach (HomeItem::ofType('project')->published()->get() as $item) {
            $home->assertSee(route('project.highlight', $item->slug), false);
            $this->get(route('project.highlight', $item->slug))->assertOk()->assertSee($item->title)->assertSee($item->summary)->assertSee($item->client);
        }
        foreach (Project::where('status', 'published')->get() as $project) {
            $this->get(route('project', $project->slug))->assertOk()->assertSee($project->title)->assertSee($project->amount_funded);
        }
        $this->get('/projects/not-a-project')->assertNotFound();
        $this->get('/project-details/not-a-project')->assertNotFound();
    }

    public function test_a_project_page_shows_only_the_parts_that_are_filled(): void
    {
        $item = HomeItem::ofType('project')->published()->first();
        $page = route('project.highlight', $item->slug);
        $this->get($page)->assertDontSee(SiteContent::text('project_challenge'))->assertDontSee(SiteContent::text('project_approach'));

        $item->update(['challenge' => 'Hard <b>problem</b>', 'approach' => 'Our way', 'results' => "90% | of households\nA plain result", 'details' => '<p>Full <strong>story</strong></p>', 'location' => 'Dodoma', 'period' => '2017–2022']);
        GalleryPhoto::create(['home_item_id' => $item->id, 'image' => $item->image, 'caption' => 'Unique photo caption', 'status' => 'published', 'sort_order' => 1]);
        $this->get($page)->assertSee('Hard <b>problem</b>')->assertDontSee('Hard <b>problem</b>', false)->assertSee('Our way')->assertSee('90%')->assertSee('of households')
            ->assertSee('A plain result')->assertSee('<strong>story</strong>', false)->assertSee('Dodoma')->assertSee('2017–2022')->assertSee('Unique photo caption');
    }

    public function test_drafts_are_hidden_from_visitors_and_addresses_stay_the_same(): void
    {
        $item = HomeItem::ofType('project')->published()->first();
        $slug = $item->slug;
        $item->update(['title' => 'A new name', 'status' => 'draft']);
        $this->assertSame($slug, $item->refresh()->slug);
        $this->get(route('project.highlight', $slug))->assertNotFound();
        $project = Project::where('status', 'published')->first();
        Project::whereKey($project->id)->update(['status' => 'draft']);
        $this->get(route('project', $project->slug))->assertNotFound();
        $this->actingAs((new User)->forceFill(['id' => 999999, 'name' => 'Admin', 'email' => 'admin@example.org'])->setRelation('role', \App\Models\Role::administrator()));
        $this->get(route('project.highlight', $slug))->assertOk()->assertSee('A new name');

        $twin = HomeItem::create(['type' => 'project', 'title' => 'Same', 'summary' => 'x', 'category' => 'WASH']);
        $this->assertSame('same', $twin->slug);
        $this->assertSame('same-2', HomeItem::create(['type' => 'project', 'title' => 'Same', 'summary' => 'x', 'category' => 'WASH'])->slug);
    }

    public function test_search_suggests_while_typing_and_opens_only_its_own_results(): void
    {
        $this->get('/')->assertSee('open-search', false);
        $box = Livewire::test(SearchBox::class)->set('query', 'n')->assertSet('suggestions', []);
        $box->set('query', 'Nyumba ni')->assertSee('<mark>Nyumba ni</mark>', false)->assertSee(SiteContent::text('search_type_project'));
        $hit = $box->get('suggestions')[0];
        $this->assertSame(route('project.highlight', 'nyumba-ni-choo'), $hit['url']);
        $before = SearchQuery::count();
        $box->call('open', 99)->assertNoRedirect()->call('open', 0)->assertRedirect($hit['url']);
        $this->assertSame($before + 1, SearchQuery::count());
        Livewire::test(SearchBox::class)->set('query', 'water')->call('search')->assertRedirect(route('search.results', ['q' => 'water']));
        Livewire::test(SearchBox::class)->set('query', 'zzzqqq')->assertSee(SiteContent::text('search_empty'));
    }

    public function test_search_text_is_escaped(): void
    {
        HomeItem::ofType('project')->published()->first()->update(['title' => '<img src=x> Zebra']);
        Livewire::test(SearchBox::class)->set('query', '<img src=x>')->assertDontSee('<img src=x>', false)->assertSee('Zebra');
        $this->get('/search?q='.urlencode('<script>alert(1)</script>'))->assertOk()->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_hidden_projects_are_not_found_by_search(): void
    {
        HomeItem::ofType('project')->published()->first()->update(['title' => 'Quokka plan', 'status' => 'draft']);
        Livewire::test(SearchBox::class)->set('query', 'Quokka')->assertSet('suggestions', []);
    }
}
