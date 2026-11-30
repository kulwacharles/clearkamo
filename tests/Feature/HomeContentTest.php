<?php

namespace Tests\Feature;

use App\Livewire\Admin\HomeContent;
use App\Livewire\Admin\HomeItems;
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
        $this->actingAs((new User)->forceFill(['id' => 999999, 'name' => 'Admin', 'email' => 'admin@example.org']));
    }

    public function test_guests_cannot_use_the_admin_screens(): void
    {
        $this->get('/admin/home-content')->assertRedirect('/admin/login');
        $this->get('/admin/home-items/project')->assertRedirect('/admin/login');
        Livewire::test(HomeContent::class)->assertStatus(401);
        Livewire::test(HomeItems::class, ['type' => 'project'])->assertStatus(401);
    }

    public function test_saved_text_appears_on_the_website_and_is_escaped(): void
    {
        $this->admin();
        Livewire::test(HomeContent::class)
            ->set('values.hero_title', 'Edited <b>headline</b>')
            ->set('values.projects_title', 'Our Work')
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
        $screen = Livewire::test(HomeItems::class, ['type' => 'project'])->call('create')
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
        Livewire::test(HomeItems::class, ['type' => 'project'])->call('create')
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
}
